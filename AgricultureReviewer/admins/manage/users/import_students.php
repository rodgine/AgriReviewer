<?php
include("../../../connections/db-connect.php");
require '../../../vendor/autoload.php'; // PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['importStudents'])) {
    if (isset($_FILES['student_file']) && $_FILES['student_file']['error'] == 0) {
        $filePath = $_FILES['student_file']['tmp_name'];
        $fileType = strtolower(pathinfo($_FILES['student_file']['name'], PATHINFO_EXTENSION));

        try {
            if ($fileType == 'csv') {
                // Handle CSV using fgetcsv()
                if (($handle = fopen($filePath, "r")) !== FALSE) {
                    $row = 0;
                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        $row++;
                        if ($row == 1) continue; // skip header
                        importStudentRow($conn, $data);
                    }
                    fclose($handle);
                }
            } elseif ($fileType == 'xlsx' || $fileType == 'xls') {
                // Handle Excel using PhpSpreadsheet
                $spreadsheet = IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $row = 0;
                foreach ($worksheet->getRowIterator() as $rowObj) {
                    $row++;
                    if ($row == 1) continue; // skip header
                    $cellIterator = $rowObj->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    $data = [];
                    foreach ($cellIterator as $cell) {
                        $data[] = trim($cell->getValue());
                    }
                    importStudentRow($conn, $data);
                }
            } else {
                echo "<script>alert('Unsupported file format. Please upload CSV or Excel.'); window.location='index_student.php';</script>";
                exit;
            }

            echo "<script>alert('Students imported successfully!'); window.location='index_student.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error: " . $e->getMessage() . "'); window.location='index_student.php';</script>";
        }
    } else {
        echo "<script>alert('File upload failed.'); window.location='index_student.php';</script>";
    }
}

function importStudentRow($conn, $data) {
    $studentId = trim($data[0]);
    $fname     = trim($data[1]);
    $mname     = trim($data[2]);
    $lname     = trim($data[3]);
    $course    = trim($data[4]);
    $semester  = trim($data[5]);
    $username  = trim($data[6]);
    $password  = trim($data[7]);

    if (!$studentId || !$fname || !$lname || !$username) return; // skip incomplete rows

    $stmt = $conn->prepare("INSERT INTO users 
        (user_id, fname, mname, lname, course, year, username, password, usertype_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 3)");
    $stmt->execute([$studentId, $fname, $mname, $lname, $course, $semester, $username, $password]);
}
?>
