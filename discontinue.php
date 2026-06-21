<?php
include_once("session.php");
require_admin();
include_once("db_connection.php");

$alert_msg = "";
$alert_type = "";

// Handle status updates
if (isset($_POST['submit'])) {
    $rollno = strtolower(trim($_POST['rollno']));
    $sem = trim($_POST['sem']);
    $dues = $_POST['dues'];
    $coursecomplete = $_POST['coursecomplete'];
    $leftdate = trim($_POST['leftdate']);
    $reason = trim($_POST['reason']);
    $conduct = trim($_POST['conduct']);
    
    // Updated SQL query using lowercase table name
    $sql = "UPDATE student SET 
        sem_studied='$sem', paid_dues='$dues', course_complete='$coursecomplete', 
        stud_left_date='$leftdate', leave_reason='$reason', conduct_char='$conduct' 
        WHERE student_roll_no='$rollno';";
        
    if ($conn->query($sql) === TRUE) {
        $conn->close();
        header("Location: generate.php");
        exit();
    } else {
        $alert_msg = "Database Error: " . $conn->error;
        $alert_type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title>Discontinue Status | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css" />
    <script>
    function setdetails(result) {
        var arr = result.split('_');
        document.getElementById('rollno').value = arr[0];
        document.getElementById('sname').value = arr[1];
        document.getElementById('pname').value = arr[2];
        document.getElementById('nation').value = arr[3];
        document.getElementById('religion').value = arr[4];
        document.getElementById('community').value = arr[5];
        document.getElementById('dob').value = arr[6];
        document.getElementById('doa').value = arr[7];
        document.getElementById('classcourse').value = arr[8];
        document.getElementById('sem').value = arr[9];
        document.getElementById('qualify').value = arr[10];
        
        if ((arr[11].toLowerCase()) === 'yes') {
            document.getElementById('duess').checked = true;
        } else {
            document.getElementById('duesn').checked = true;
        }
        
        if ((arr[12].toLowerCase()) === 'yes') {
            document.getElementById('ccs').checked = true;
        } else {
            document.getElementById('ccn').checked = true;
        }
        
        document.getElementById('leftdate').value = arr[13];
        document.getElementById('reason').value = arr[14];
        document.getElementById('conduct').value = arr[15];
    }
    </script>
</head>
<body>

<?php include_once("navbar.php"); ?>

<main class="container-modern" style="max-width: 800px;">
    <div class="page-header">
        <h1 class="page-title">Discontinue Status</h1>
        <p class="page-subtitle">Update leaving details and clearance info for discontinued students</p>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?>"><?php echo htmlspecialchars($alert_msg); ?></div>
    <?php endif; ?>

    <!-- Search Section -->
    <div class="card-modern">
        <h3 class="card-title">Search Student</h3>
        <form action="discontinue.php" method="POST" style="display: flex; gap: 12px; align-items: flex-end;">
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label for="edit_search">Roll Number</label>
                <input type="text" name="edit" id="edit_search" placeholder="e.g. 18cse001" required>
            </div>
            <button type="submit" name="search" class="btn btn-primary" style="height: 42px;">Search Record</button>
        </form>
    </div>

    <!-- Edit Form (always visible, populates via search) -->
    <div class="card-modern">
        <h3 class="card-title">Update Discontinue Clearance Info</h3>
        <form action="discontinue.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="rollno">Roll Number (Read-only)</label>
                    <input type="text" id="rollno" name="rollno" readonly placeholder="Roll Number" style="background-color: #f1f5f9; cursor: not-allowed;">
                </div>
                <div class="form-group">
                    <label for="sname">Full Name (Disabled)</label>
                    <input type="text" id="sname" disabled placeholder="Student Name" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pname">Parent / Guardian Name (Disabled)</label>
                    <input type="text" id="pname" disabled placeholder="Parent Name" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
                <div class="form-group">
                    <label for="nation">Nationality (Disabled)</label>
                    <input type="text" id="nation" disabled placeholder="Nationality" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="religion">Religion (Disabled)</label>
                    <input type="text" id="religion" disabled placeholder="Religion" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
                <div class="form-group">
                    <label for="community">Community (Disabled)</label>
                    <input type="text" id="community" disabled placeholder="Community" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth (Disabled)</label>
                    <input type="text" id="dob" disabled placeholder="DOB" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
                <div class="form-group">
                    <label for="doa">Date of Admission (Disabled)</label>
                    <input type="text" id="doa" disabled placeholder="DOJ" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="classcourse">Class & Course of Study (Disabled)</label>
                    <input type="text" id="classcourse" disabled placeholder="Course" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
                <div class="form-group">
                    <label for="qualify">Qualifications to proceed (Disabled)</label>
                    <input type="text" id="qualify" disabled placeholder="Qualified" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.8;">
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 20px 0;">
            <h4 style="font-size: 0.95rem; font-weight: 600; margin-bottom: 16px; color: var(--primary);">Editable Clearance Fields</h4>

            <div class="form-row">
                <div class="form-group">
                    <label for="sem">Semester Studied/Completed at leaving</label>
                    <input type="text" id="sem" name="sem" placeholder="e.g. 5" required>
                </div>
                <div class="form-group">
                    <label for="leftdate">Date student left the College</label>
                    <input type="text" name="leftdate" id="leftdate" placeholder="DD-MM-YYYY" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Has student paid all dues to the College?</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" value="Yes" id="duess" name="dues" required> Yes
                        </label>
                        <label class="radio-label">
                            <input type="radio" value="No" id="duesn" name="dues" required> No
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Has student completed the Course?</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" value="Yes" id="ccs" name="coursecomplete" required> Yes
                        </label>
                        <label class="radio-label">
                            <input type="radio" value="No" id="ccn" name="coursecomplete" required> No
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="reason">Reason for leaving</label>
                    <input type="text" id="reason" name="reason" placeholder="e.g. Discontinued" required>
                </div>
                <div class="form-group">
                    <label for="conduct">Student's Conduct and Character</label>
                    <input type="text" id="conduct" name="conduct" placeholder="e.g. Good" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <a href="generate.php" class="btn btn-outline">Back to Dashboard</a>
                <button type="submit" name="submit" id="submit" class="btn btn-primary" style="min-width: 120px;">Save Updates</button>
            </div>
        </form>
    </div>
</main>

<?php
// Handle record search
if (isset($_POST['search'])) {
    if (isset($_POST['edit'])) {
        $roll = strtolower(trim($_POST['edit']));
        // Fix table name to lowercase 'student'
        $sql1 = "SELECT * FROM student WHERE student_roll_no='$roll'";
        $selectRes = $conn->query($sql1);
        
        if ($selectRes && $selectRes->num_rows > 0) {
            $row = $selectRes->fetch_assoc();
            $values = $row['student_roll_no'] . '_' . $row['student_name'] . '_' . $row['parent_name'] . '_' . $row['nationality'] . '_' . $row['religion']
                . '_' . $row['community'] . '_' . $row['date_of_birth'] . '_' . $row['date_of_join'] . '_' . $row['class_course'] . '_' . $row['sem_studied']
                . '_' . $row['qualified'] . '_' . $row['paid_dues'] . '_' . $row['course_complete'] . '_' . $row['stud_left_date'] . '_' . $row['leave_reason'] . '_' . $row['conduct_char'];
            echo "<script>setdetails('$values');</script>";
        } else {
            echo "<script>alert('No student records found with Roll Number: " . htmlspecialchars($roll) . "')</script>";
        }
    }
}

echo "<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>";
?>
</body>
</html>