<?php
// Set headers to force download as CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=student_template.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Write header row
fputcsv($output, ['student_id','firstname','middlename','lastname','course','semester','username','password']);

// Example rows (optional – admins can overwrite/delete them)
fputcsv($output, ['2025001','Juan','D','Dela Cruz','BSIT','1ST SEMESTER','juandelacruz','pass123']);
fputcsv($output, ['2025002','Maria','S','Santos','BSA','2ND SEMESTER','mariasantos','secret456']);
fputcsv($output, ['2025003','Jose','P','Reyes','BSBA','1ST SEMESTER','josereyes','welcome789']);

fclose($output);
exit;
?>
