<?php
// start buffering so header() calls later won't error
ob_start();

// composer autoload (adjust path if needed)
require __DIR__ . '/../../../vendor/autoload.php';

include("../../header.php"); // includes DB connection $conn and other site header
include("modals.php");

use PhpOffice\PhpWord\IOFactory;

$id = $_SESSION['user_id'] ?? null;
if (!$id) {
    echo '<script>window.location="../../login.php"</script>';
    exit;
}

/**
 * Extract document.xml text and media from .docx, replacing images with [IMAGE:path] markers.
 * Returns the extracted plain-text string (with [IMAGE:...] markers).
 */
function extractDocxTextAndImages($docxPath, $outputImageDirRelative = 'uploads/bulk_images/') {
    // ensure output dir exists (relative to this php file)
    $outputDir = __DIR__ . '/' . $outputImageDirRelative;
    if (!is_dir($outputDir)) mkdir($outputDir, 0755, true);

    $zip = new ZipArchive();
    $text = '';

    if ($zip->open($docxPath) !== true) {
        throw new Exception("Unable to open .docx file as zip.");
    }

    // 1) read rels to map rId => target (e.g. word/media/image1.png)
    $rels = [];
    $relsXml = $zip->getFromName('word/_rels/document.xml.rels');
    if ($relsXml !== false) {
        $domRels = new DOMDocument();
        // suppress warnings from malformed xml
        @$domRels->loadXML($relsXml);
        foreach ($domRels->getElementsByTagName('Relationship') as $rel) {
            $id = $rel->getAttribute('Id');
            $target = $rel->getAttribute('Target'); // e.g. 'media/image1.png'
            if ($id && $target) $rels[$id] = $target;
        }
    }

    // 2) Extract all media files to outputDir and build mapping filename => saved path
    $mediaFiles = []; // e.g. 'word/media/image1.png' => 'uploads/bulk_images/image1_123.png'
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        if (strpos($name, 'word/media/') === 0) {
            $raw = $zip->getFromIndex($i);
            $basename = basename($name);
            // make unique filename to avoid collisions
            $uniq = uniqid('img_') . '_' . $basename;
            $savedPath = $outputDir . $uniq;
            file_put_contents($savedPath, $raw);
            // store mapping relative to web root (so you can use <img src="...">)
            $mediaFiles[$name] = $outputImageDirRelative . $uniq;
        }
    }

    // 3) Read document.xml, replace image references (<a:blip r:embed="rIdX" />) with markers
    $docXml = $zip->getFromName('word/document.xml');
    $zip->close();

    if ($docXml === false) {
        throw new Exception("Could not find word/document.xml inside docx.");
    }

    // Replace <a:blip r:embed="rIdX" .../> with a placeholder [IMAGE:path]
    // Find all r:embed occurrences
    $docXmlProcessed = $docXml;

    // pattern to find r:embed="rId..." occurrences inside blip or imagedata
    preg_match_all('/r:embed="(rId[0-9]+)"/i', $docXml, $embedMatches);
    if (!empty($embedMatches[1])) {
        foreach ($embedMatches[1] as $rId) {
            $target = $rels[$rId] ?? null; // e.g. media/image1.png
            if ($target) {
                $wordMediaPath = 'word/' . $target; // path inside zip
                $savedRelative = $mediaFiles[$wordMediaPath] ?? null;
                if ($savedRelative) {
                    // replace nearby blip/imagedata tag with [IMAGE:...]
                    // We'll replace the first occurrence of the rId attribute with the marker.
                    // Simpler approach: replace the whole <w:drawing>...</w:drawing> containing that rId with the marker.
                    $pattern = '/<w:drawing[^>]*?>.*?'.$rId.'.*?<\/w:drawing>/si';
                    $docXmlProcessed = preg_replace($pattern, '[IMAGE:'.$savedRelative.']', $docXmlProcessed, 1);
                    // fallback: replace <a:blip r:embed="rIdX" .../> itself
                    $docXmlProcessed = preg_replace('/<a:blip[^>]*r:embed="'.$rId.'"[^>]*\/>/i', '[IMAGE:'.$savedRelative.']', $docXmlProcessed);
                    $docXmlProcessed = preg_replace('/<v:imagedata[^>]*r:id="'.$rId.'"[^>]*\/>/i', '[IMAGE:'.$savedRelative.']', $docXmlProcessed);
                } else {
                    // if we couldn't find saved image, still replace with a generic token
                    $docXmlProcessed = preg_replace('/<w:drawing[^>]*?>.*?'.$rId.'.*?<\/w:drawing>/si', '[IMAGE:]', $docXmlProcessed, 1);
                }
            }
        }
    }

    // 4) Convert XML to plain text: extract all <w:t> nodes (text runs) and put newline at </w:p>
    // Insert a newline placeholder for paragraph endings to keep structure
    $docXmlProcessed = preg_replace('/<\/w:p>/i', "</w:p>\n", $docXmlProcessed);

    // parse DOM and collect text nodes
    $dom = new DOMDocument();
    // suppress warnings
    @$dom->loadXML($docXmlProcessed);

    $xpath = new DOMXPath($dom);
    // register namespaces used in Word document if present (helps selecting w:t)
    $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

    $textPieces = [];
    // collect text from w:t elements
    $nodes = $xpath->query('//w:t');
    foreach ($nodes as $n) {
        $textPieces[] = $n->nodeValue;
    }

    // also include the IMAGE placeholders: they may not be in w:t nodes; so fallback to strip tags
    $stripped = strip_tags($docXmlProcessed);
    // normalize whitespace and return
    // preserve [IMAGE:...] tokens as-is
    $stripped = html_entity_decode($stripped, ENT_QUOTES | ENT_XML1, 'UTF-8');
    // normalize multiple newlines
    $stripped = preg_replace('/\r\n|\r/', "\n", $stripped);
    $stripped = preg_replace("/\n{3,}/", "\n\n", $stripped);

    return trim($stripped);
}

/**
 * Parse questions from the plain extracted text.
 * Accepts optional [IMAGE:...] line right after Q: line.
 */
function parseQuestionsFromTextWithImageTokens($text) {
    $parsed = [];

    // Make parser tolerant: allow optional [IMAGE:...] between Q: and A)
    $pattern = '/Q:\s*(.*?)\s*(?:\n\[IMAGE:([^\]]+)\]\s*)?\nA\)\s*(.*?)\s*\nB\)\s*(.*?)\s*\nC\)\s*(.*?)\s*\nD\)\s*(.*?)\s*\nANSWER:\s*([A-D])\s*\nSUBJECT:\s*(.*?)\s*\nCOURSE:\s*(.*?)\s*\nDIFFICULTY:\s*(\d+)(?:\s*\nRATIONALE:\s*(.*?))?(?:\n|$)/is';

    if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $m) {
            $qdesc = trim($m[1]);
            $imagePath = isset($m[2]) ? trim($m[2]) : '';
            $optA = trim($m[3]);
            $optB = trim($m[4]);
            $optC = trim($m[5]);
            $optD = trim($m[6]);
            $ansLetter = strtoupper(trim($m[7]));
            $subject = trim($m[8]);
            $course = trim($m[9]);
            $difficulty = intval($m[10] ?? 1);
            $rationale = trim($m[11] ?? '');

            $map = ['A' => $optA, 'B' => $optB, 'C' => $optC, 'D' => $optD];
            $correctText = $map[$ansLetter] ?? '';

            $parsed[] = [
                'question_desc' => $qdesc,
                'option_a' => $optA,
                'option_b' => $optB,
                'option_c' => $optC,
                'option_d' => $optD,
                'correct_answer' => $correctText,
                'attachment_file' => $imagePath ?: 'files/',
                'difficulty_id' => $difficulty,
                'subject' => $subject,
                'Course' => $course,
                'rationale' => $rationale
            ];
        }
    }

    return $parsed;
}

// --- Handle POST flows: parse (preview) and import (insert) ---
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // parse uploaded docx
    if (isset($_POST['action']) && $_POST['action'] === 'parse' && isset($_FILES['questions_file'])) {
        $file = $_FILES['questions_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Upload failed with error code " . $file['error'];
        } else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($ext !== 'docx') {
                $errors[] = "Only .docx files are accepted.";
            } else {
                // move uploaded to tmp file (to ensure ZipArchive can open it)
                $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'upload_' . uniqid() . '.docx';
                if (!move_uploaded_file($file['tmp_name'], $tmpPath)) {
                    $errors[] = "Failed to move uploaded file.";
                } else {
                    try {
                        $extractedText = extractDocxTextAndImages($tmpPath, 'uploads/bulk_images/');
                        $parsed = parseQuestionsFromTextWithImageTokens($extractedText);
                        if (empty($parsed)) {
                            $errors[] = "No questions found in the uploaded file. Make sure the file follows the required format and uses the QUESTION block structure.";
                        } else {
                            $_SESSION['parsed_questions_preview'] = $parsed;
                        }
                    } catch (Exception $e) {
                        $errors[] = "Error processing DOCX file: " . $e->getMessage();
                    }
                    @unlink($tmpPath);
                }
            }
        }
    }

    // import confirmed questions (from preview)
    if (isset($_POST['action']) && $_POST['action'] === 'import' && !empty($_POST['confirm'])) {
        $toImport = $_SESSION['parsed_questions_preview'] ?? null;
        if (empty($toImport)) {
            $errors[] = "Nothing to import. Re-upload and preview first.";
        } else {
            $inserted = 0;
            $stmtIns = $conn->prepare("
                INSERT INTO questions 
                (question_desc, option_a, option_b, option_c, option_d, correct_answer, user_id, attachment_file, difficulty_id, subject, Course, rationale)
                VALUES (:question_desc, :option_a, :option_b, :option_c, :option_d, :correct_answer, :user_id, :attachment_file, :difficulty_id, :subject, :Course, :rationale)
            ");
            try {
                $conn->beginTransaction();
                foreach ($toImport as $item) {
                    $stmtIns->execute([
                        ':question_desc' => $item['question_desc'],
                        ':option_a' => $item['option_a'],
                        ':option_b' => $item['option_b'],
                        ':option_c' => $item['option_c'],
                        ':option_d' => $item['option_d'],
                        ':correct_answer' => $item['correct_answer'],
                        ':user_id' => $id,
                        ':attachment_file' => $item['attachment_file'],
                        ':difficulty_id' => $item['difficulty_id'],
                        ':subject' => $item['subject'],
                        ':Course' => $item['Course'],
                        ':rationale' => $item['rationale']
                    ]);
                    $inserted++;
                }
                $conn->commit();
                $success = "{$inserted} questions imported successfully.";
                unset($_SESSION['parsed_questions_preview']);
            } catch (Exception $e) {
                $conn->rollBack();
                $errors[] = "Database insert failed: " . $e->getMessage();
            }
        }
    }
}

// Cancel preview via GET
if (isset($_GET['clear_preview'])) {
    unset($_SESSION['parsed_questions_preview']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch questions for display
$stmt = $conn->prepare("SELECT * FROM questions WHERE user_id = ?");
$stmt->execute([$id]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Question Bank</title>
  <link rel="stylesheet" href="../../../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <style>
    #stretch { width: 10%; height: 50px; }
    #stretch img { width: 100%; height: 100%; object-fit: cover; }
    .preview-table td, .preview-table th { vertical-align: middle; }
  </style>
</head>
<body>
<div class="content-wrapper">
  <section class="content-header">
    <h1>TEST QUESTIONNAIRE</h1>
    <ol class="breadcrumb">
      <li><i class="fa fa-dashboard"></i> Assessments</li>
      <li class="active">Test Questionnaire</li>
    </ol>
  </section>

  <section class="content">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $err) echo htmlspecialchars($err) . "<br>"; ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="box">
      <div class="box-header">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-question">Add Question</button>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-upload">Bulk Upload</button>
      </div>

      <div class="box-body table-responsive no-padding">
        <table id="example1" class="table table-hover">
          <thead>
            <th></th>
            <th>Course</th>
            <th>Subject</th>
            <th>Questions</th>
            <th>Option A</th>
            <th>Option B</th>
            <th>Option C</th>
            <th>Option D</th>
            <th>Correct Answer</th>
            <th>Rationale</th>
            <th>Image</th>
            <th>Difficulty</th>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): 
              $difficulty = ($row['difficulty_id']==1) ? "EASY" : (($row['difficulty_id']==2) ? "MODERATE" : "DIFFICULT");
            ?>
            <tr>
              <td>
                <a title="Edit" href="question-update.php?id=<?= $row['q_id']; ?>"><i class="fa fa-edit"></i></a>
                <a title="Delete" class="removeQuestion" href="btn_functions.php?action=remove&id=<?= $row['q_id']; ?>"><i class="fa fa-times"></i></a>
              </td>
              <td><?= htmlspecialchars($row['Course']) ?></td>
              <td><?= htmlspecialchars($row['subject']) ?></td>
              <td><?= nl2br(htmlspecialchars($row['question_desc'])) ?></td>
              <td><?= nl2br(htmlspecialchars($row['option_a'])) ?></td>
              <td><?= nl2br(htmlspecialchars($row['option_b'])) ?></td>
              <td><?= nl2br(htmlspecialchars($row['option_c'])) ?></td>
              <td><?= nl2br(htmlspecialchars($row['option_d'])) ?></td>
              <td><?= nl2br(htmlspecialchars($row['correct_answer'])) ?></td>
              <td><?= nl2br(htmlspecialchars($row['rationale'])) ?></td>
              <?php if (empty($row['attachment_file']) || $row['attachment_file'] === 'files/'): ?>
                <td id="stretch">None</td>
              <?php else: ?>
                <td id="stretch"><img src="<?= htmlspecialchars($row['attachment_file']) ?>" alt="attachment"></td>
              <?php endif; ?>
              <td><?= $difficulty ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Bulk upload modal -->
    <div class="modal fade" id="modal-upload" tabindex="-1" role="dialog">
      <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
          <input type="hidden" name="action" value="parse">
          <div class="modal-header">
            <h4 class="modal-title">Upload DOCX with Questions (images supported)</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Select DOCX file</label>
              <input type="file" name="questions_file" accept=".docx" required class="form-control">
            </div>
            <p class="text-muted small">Format a question as:
<pre>Q: Question text
(optional: insert an image inline url or actual image)
A) Option A
B) Option B
C) Option C
D) Option D
ANSWER: A
SUBJECT: SubjectName
COURSE: CourseName
DIFFICULTY: 1
RATIONALE: reason of the correct answer</pre>
            The importer will extract embedded images and attach them to the question.</p>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Upload & Preview</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
    <style>
      .modal-lg{
        max-width: 2500px !important;
      }

    </style>
    <!-- Preview modal (if preview exists) -->
    <?php if (!empty($_SESSION['parsed_questions_preview'])): ?>
      <div class="modal fade in" id="modal-preview" style="display:block;">
        <div class="modal-dialog modal-lg">
          <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="import">
            <input type="hidden" name="confirm" value="1">
            <div class="modal-header">
              <h4 class="modal-title">Preview parsed questions</h4>
            </div>
            <div class="modal-body">
              <div class="table-responsive">
                <table id="example1" class="table table-hover table-striped preview-table">
                  <thead><tr><th>#</th><th>Subject</th><th>Course</th><th>Question</th><th>A</th><th>B</th><th>C</th><th>D</th><th>Answer</th><th>Difficulty</th><th>Rationale</th><th>Image</th></tr></thead>
                  <tbody>
                    <?php foreach ($_SESSION['parsed_questions_preview'] as $i => $pq): ?>
                      <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($pq['subject']) ?></td>
                        <td><?= htmlspecialchars($pq['Course']) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['question_desc'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['option_a'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['option_b'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['option_c'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['option_d'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['correct_answer'])) ?></td>
                        <td><?= intval($pq['difficulty_id']) ?></td>
                        <td><?= nl2br(htmlspecialchars($pq['rationale'] ?? '')) ?></td>
                        <td>
                          <?php if (!empty($pq['attachment_file']) && $pq['attachment_file'] !== 'files/'): ?>
                            <img src="<?= htmlspecialchars($pq['attachment_file']) ?>" style="max-height:80px;">
                          <?php else: ?>
                            None
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-success">Confirm Import</button>
              <a href="?clear_preview=1" class="btn btn-default">Cancel</a>
            </div>
          </form>
        </div>
      </div>
      <script>$('#modal-preview').modal('show');</script>
    <?php endif; ?>

  </section>
</div>

<?php include("../../footer.php"); ?>

<script src="../../../../bower_components/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // show modal preview if exists (for safety in case display didn't auto show)
  $(function(){
    if ($('#modal-preview').length) {
      $('#modal-preview').modal('show');
    }
  });

  $(document).on("copy cut", function(e) {
    Swal.fire({
      icon: 'warning',
      title: 'Copy Disabled',
      text: 'Copying test questions is not allowed!',
      confirmButtonText: 'OK',
      width: '400px'
    });
    e.preventDefault();
  });

  $(document).on("click",".removeQuestion",function(){
    return confirm("Do you want to delete this question?");
  });
</script>
</body>
</html>