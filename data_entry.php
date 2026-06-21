<?php
include_once("session.php");
require_admin(); // Admins only can insert data
include_once("db_connection.php");

$alert_msg = "";
$alert_type = "";

function dateFormatchange($str) {
    if (empty($str)) return "";
    $orgDate = $str;  
    $newDate = date("d-m-Y", strtotime($orgDate));  
    return $newDate;
}

if (isset($_POST['submit'])) {
    $rollno = strtolower(trim($_POST['rollno']));
    $sname = trim($_POST['sname']);
    $pname = trim($_POST['pname']);
    $nation = trim($_POST['nation']);
    $religion = trim($_POST['religion']);
    $community = trim($_POST['community']);
    $dob = dateFormatchange($_POST['dob']);
    $doa = dateFormatchange($_POST['doa']);
    $classcourse = trim($_POST['classcourse']);
    $sem = trim($_POST['sem']);
    $qualify = trim($_POST['qualify']);
    $dues = $_POST['dues'];
    $coursecomplete = $_POST['coursecomplete'];
    $leftdate = dateFormatchange($_POST['leftdate']);
    $reason = trim($_POST['reason']);
    $conduct = trim($_POST['conduct']);
    
    // Check if roll number already exists
    $check_sql = "SELECT student_roll_no FROM student WHERE student_roll_no = '$rollno'";
    $check_res = $conn->query($check_sql);
    
    if ($check_res && $check_res->num_rows > 0) {
        $alert_msg = "Error: A student with Roll Number '" . htmlspecialchars($rollno) . "' already exists.";
        $alert_type = "danger";
    } else {
        $sql = "INSERT INTO student (student_roll_no, student_name, parent_name, nationality, religion, community, date_of_birth, date_of_join, class_course, sem_studied, qualified, paid_dues, course_complete, stud_left_date, leave_reason, conduct_char)  
                VALUES ('$rollno', '$sname', '$pname', '$nation', '$religion', '$community', '$dob', '$doa', '$classcourse', '$sem', '$qualify', '$dues', '$coursecomplete', '$leftdate', '$reason', '$conduct')";
            
        if ($conn->query($sql) === TRUE) {
            $alert_msg = "Student details saved successfully!";
            $alert_type = "success";
        } else {
            $alert_msg = "Database Error: " . $conn->error;
            $alert_type = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title>Student Data Entry | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css" />
</head>
<body>

<?php include_once("navbar.php"); ?>

<main class="container-modern" style="max-width: 800px;">
    <div class="page-header">
        <h1 class="page-title">Student Data Entry</h1>
        <p class="page-subtitle">Add a new student profile to the database</p>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?>"><?php echo htmlspecialchars($alert_msg); ?></div>
    <?php endif; ?>

    <div class="card-modern">
        <h3 class="card-title">Student Academic & Personal Details</h3>
        <form action="data_entry.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="rollno">Roll Number</label>
                    <input type="text" id="rollno" name="rollno" placeholder="e.g. 18cse01" required>
                </div>
                <div class="form-group">
                    <label for="sname">Full Name of Student</label>
                    <input type="text" id="sname" name="sname" placeholder="e.g. Kumar S" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pname">Parent / Guardian Name</label>
                    <input type="text" id="pname" name="pname" placeholder="e.g. Saravanan R" required>
                </div>
                <div class="form-group">
                    <label for="nation">Nationality</label>
                    <input type="text" id="nation" name="nation" value="Indian" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="religion">Religion</label>
                    <input type="text" id="religion" name="religion" placeholder="e.g. Hindu" required>
                </div>
                <div class="form-group">
                    <label for="community">Community</label>
                    <input type="text" id="community" name="community" placeholder="e.g. BC" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth (DOB)</label>
                    <input type="date" id="dob" name="dob" required>
                </div>
                <div class="form-group">
                    <label for="doa">Date of Admission (DOJ)</label>
                    <input type="date" id="doa" name="doa" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="classcourse">Class & Course of Study</label>
                    <input type="text" id="classcourse" name="classcourse" placeholder="e.g. B.E, Mechanical Engineering" required>
                </div>
                <div class="form-group">
                    <label for="sem">Semester completed at time of leaving</label>
                    <input type="text" id="sem" name="sem" placeholder="e.g. 8" required>
                </div>
            </div>

            <div class="form-group">
                <label for="qualify">Is student qualified to proceed to next semester?</label>
                <input type="text" id="qualify" name="qualify" placeholder="e.g. Refer Marksheet or Yes" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Has student paid all dues to the College?</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" value="Yes" name="dues" checked> Yes
                        </label>
                        <label class="radio-label">
                            <input type="radio" value="No" name="dues"> No
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Has student completed the Course?</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" value="Yes" name="coursecomplete" checked> Yes
                        </label>
                        <label class="radio-label">
                            <input type="radio" value="No" name="coursecomplete"> No
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="leftdate">Date student left the College</label>
                    <input type="date" name="leftdate" id="leftdate" required>
                </div>
                <div class="form-group">
                    <label for="reason">Reason for leaving</label>
                    <input type="text" id="reason" name="reason" placeholder="e.g. Course Complete" required>
                </div>
            </div>

            <div class="form-group">
                <label for="conduct">Student's Conduct and Character</label>
                <input type="text" id="conduct" name="conduct" placeholder="e.g. Good" required>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <a href="generate.php" class="btn btn-outline">Back to Dashboard</a>
                <button type="submit" name="submit" id="submit" class="btn btn-primary" style="min-width: 120px;">Save Details</button>
            </div>
        </form>
    </div>
</main>

<script>
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>
</body>
</html>