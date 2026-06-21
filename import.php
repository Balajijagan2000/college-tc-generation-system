<?php
include_once("session.php");
require_admin(); // Admins only can import Excel/CSV files
include_once("db_connection.php");

$alert_msg = "";
$alert_type = "";

function getDateof($number) {
    if (strpos($number, '/') === false && strpos($number, '-') === false) {
        $excelDate = intval($number);
        $miliseconds = ($excelDate - (25567 + 2)) * 86400 * 1000;
        $seconds = $miliseconds / 1000;
        return date("d-m-Y", $seconds);
    } elseif (strpos($number, '/') !== false) {
        $arr = explode("/", $number);
        return $arr[0] . '-' . $arr[1] . '-' . $arr[2];
    }
    return $number;
}

function dateFormat($str) {
    if (strpos($str, '/') !== false) {
        $arr = explode("/", $str);
        return $arr[0] . '-' . $arr[1] . '-' . $arr[2];
    }
    return $str;
}

if (isset($_POST["submit"])) {
    if (isset($_FILES['csvfile']) && $_FILES['csvfile']['name'] != "") {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file1 = $_FILES['csvfile']['name'];
        $path = pathinfo($file1);
        $filename = $path['filename'];
        $ext = strtolower($path['extension']);
        $temp_name = $_FILES['csvfile']['tmp_name'];
        
        $path_filename_ext = $target_dir . $filename . "." . $ext;
        $allowedExtensions = array("xls", "xlsx", "csv");
        
        if (in_array($ext, $allowedExtensions)) {
            // Delete file if already exists to overwrite fresh
            if (file_exists($path_filename_ext)) {
                unlink($path_filename_ext);
            }
            
            if (move_uploaded_file($temp_name, $path_filename_ext)) {
                $file = $path_filename_ext;
                
                if ($ext === 'xls' || $ext === 'xlsx') {
                    $tempo = 1;
                    include('lib/phpexcel/Classes/PHPExcel/IOFactory.php');
                    try {
                        $objPHPExcel = PHPExcel_IOFactory::load($file);
                    } catch (Exception $e) {
                        die('Error loading file "' . pathinfo($file, PATHINFO_BASENAME) . '": ' . $e->getMessage());
                    }
                    
                    $sheet = $objPHPExcel->getSheet(0);
                    $total_rows = $sheet->getHighestRow();
                    $highestColumn = $sheet->getHighestColumn();
                    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
                    
                    $records = array();
                    for ($row = 1; $row <= $total_rows; ++$row) {
                        for ($col = 0; $col < $highestColumnIndex; ++$col) {
                            $cell = $sheet->getCellByColumnAndRow($col, $row);
                            $val = $cell->getValue();
                            $records[$row][$col] = $val;
                        }
                    }
                    
                    $flag = 1;
                    foreach ($records as $row) {
                        if ($flag == 1) {
                            $flag = 0;
                            continue; // Skip header row
                        }
                        
                        $roll = strtolower(trim($row[0]));
                        if (empty($roll)) continue;
                        
                        // Use INSERT IGNORE or standard query
                        $query = "INSERT INTO student(student_roll_no, student_name, parent_name, nationality, religion, community, date_of_birth, date_of_join, class_course, sem_studied, qualified, paid_dues, course_complete, stud_left_date, leave_reason, conduct_char) 
                                  VALUES('$roll', '$row[1]', '$row[2]', '$row[3]', '$row[4]', '$row[5]', '" . getDateof($row[6]) . "', '" . getDateof($row[7]) . "', '$row[8]', '$row[9]', '$row[10]', '$row[11]', '$row[12]', '" . getDateof($row[13]) . "', '$row[14]', '$row[15]')";
                        
                        $result = $conn->query($query);
                        if ($result === FALSE) {
                            $tempo = 0;
                        }
                    }
                    
                    if ($tempo == 1) {
                        $alert_msg = "Excel file imported and student records updated successfully!";
                        $alert_type = "success";
                    } else {
                        $alert_msg = "Import completed, but some records were already in the database or had invalid/empty fields.";
                        $alert_type = "warning";
                    }
                } elseif ($ext === 'csv') {
                    $temp1 = 1;
                    if (($file1 = fopen($file, "r")) !== FALSE) {
                        $flag = 1;
                        while (($getData = fgetcsv($file1, 10000, ",")) !== FALSE) {
                            if ($flag == 1) {
                                $flag = 0;
                                continue; // Skip header row
                            }
                            
                            $roll = strtolower(trim($getData[0]));
                            if (empty($roll)) continue;
                            
                            $sql = "INSERT INTO student(student_roll_no, student_name, parent_name, nationality, religion, community, date_of_birth, date_of_join, class_course, sem_studied, qualified, paid_dues, course_complete, stud_left_date, leave_reason, conduct_char) 
                                    VALUES ('$roll', '$getData[1]', '$getData[2]', '$getData[3]', '$getData[4]', '$getData[5]', '" . dateFormat($getData[6]) . "', '" . dateFormat($getData[7]) . "', '$getData[8]', '$getData[9]', '$getData[10]', '" . strtolower($getData[11]) . "', '" . strtolower($getData[12]) . "', '" . dateFormat($getData[13]) . "', '$getData[14]', '$getData[15]')";
                            
                            $result = $conn->query($sql);
                            if ($result === FALSE) {
                                $temp1 = 0;
                            }
                        }
                        fclose($file1);
                    }
                    
                    if ($temp1 == 1) {
                        $alert_msg = "CSV file imported and student records updated successfully!";
                        $alert_type = "success";
                    } else {
                        $alert_msg = "Import completed, but some records were already in the database or had invalid/empty fields.";
                        $alert_type = "warning";
                    }
                }
            } else {
                $alert_msg = "Failed to upload file to the server.";
                $alert_type = "danger";
            }
        } else {
            $alert_msg = "Invalid file format. Please upload an Excel (.xls, .xlsx) or CSV (.csv) file.";
            $alert_type = "danger";
        }
    } else {
        $alert_msg = "Please select a file to upload.";
        $alert_type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title>Import Student Records | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css" />
</head>
<body>

<?php include_once("navbar.php"); ?>

<main class="container-modern" style="max-width: 650px;">
    <div class="page-header">
        <h1 class="page-title">Import Student Records</h1>
        <p class="page-subtitle">Batch import student profiles into the database using Excel or CSV files</p>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?>"><?php echo htmlspecialchars($alert_msg); ?></div>
    <?php endif; ?>

    <div class="card-modern">
        <h3 class="card-title">Upload Import File</h3>
        
        <div class="alert alert-info" style="font-size: 0.825rem; margin-bottom: 24px;">
            <strong>Expected Columns Structure (16 Columns):</strong><br>
            Roll No, Student Name, Parent Name, Nationality, Religion, Community, Date of Birth (DD-MM-YYYY), Date of Join (DD-MM-YYYY), Class/Course, Semester, Qualified, Paid Dues (Yes/No), Course Complete (Yes/No), Left Date (DD-MM-YYYY), Leave Reason, Conduct.
        </div>

        <form action="import.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select CSV/Excel File</label>
                <div class="file-upload-wrapper">
                    <span class="upload-icon">📊</span>
                    <p class="upload-text" id="upload-label">Drag and drop file here, or click to choose</p>
                    <input type="file" name="csvfile" id="csvfile" accept=".csv, .xls, .xlsx" required onchange="updateFilename()">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <a href="generate.php" class="btn btn-outline">Cancel</a>
                <button type="submit" name="submit" class="btn btn-primary" style="min-width: 120px;">Upload File</button>
            </div>
        </form>
    </div>
</main>

<script>
function updateFilename() {
    var input = document.getElementById('csvfile');
    var label = document.getElementById('upload-label');
    if (input.files.length > 0) {
        label.textContent = "Selected: " + input.files[0].name + " (" + (input.files[0].size / 1024).toFixed(1) + " KB)";
        label.style.fontWeight = "600";
        label.style.color = "var(--primary)";
    } else {
        label.textContent = "Drag and drop file here, or click to choose";
        label.style.fontWeight = "normal";
        label.style.color = "var(--text-muted)";
    }
}

if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>
</body>
</html>