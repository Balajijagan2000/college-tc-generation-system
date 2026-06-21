<?php
// Enforce session access
include_once("session.php");
include_once("db_connection.php");

// Fetch dynamic college config
$config_sql = "SELECT * FROM college_config LIMIT 1";
$config_res = $conn->query($config_sql);
$college = $config_res->fetch_assoc();

$logo_path = (!empty($college['logo_path']) && file_exists($college['logo_path'])) ? $college['logo_path'] : 'logo.png';
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title>Home | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css?v=<?php echo time(); ?>" />
    <script src="Libraries/html2canvas/html2canvas-1.3.2.min.js"></script>
    <script src="Libraries/jspdf/jspdf-1.5.3.min.js"></script>
    
    <script type="text/javascript">
    // Helper function to convert numeric date/year to words
    function toWordsconver(s) {
        var th_val = ['', 'Thousand', 'Million', 'Billion', 'Trillion'];
        var dg_val = ['Zero', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
        var tn_val = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        var tw_val = ['Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        s = s.toString().replace(/[\, ]/g, '');
        if (s != parseFloat(s)) return 'not a number';
        var x_val = s.indexOf('.');
        if (x_val == -1) x_val = s.length;
        if (x_val > 15) return 'too big';
        var n_val = s.split('');
        var str_val = '';
        var sk_val = 0;
        for (var i = 0; i < x_val; i++) {
            if ((x_val - i) % 3 == 2) {
                if (n_val[i] == '1') {
                    str_val += tn_val[Number(n_val[i + 1])] + ' ';
                    i++;
                    sk_val = 1;
                } else if (n_val[i] != 0) {
                    str_val += tw_val[n_val[i] - 2] + ' ';
                    sk_val = 1;
                }
            } else if (n_val[i] != 0) {
                str_val += dg_val[n_val[i]] + ' ';
                if ((x_val - i) % 3 == 0) str_val += 'Hundred ';
                sk_val = 1;
            }
            if ((x_val - i) % 3 == 1) {
                if (sk_val) str_val += th_val[(x_val - i - 1) / 3] + ' ';
                sk_val = 0;
            }
        }
        if (x_val != s.length) {
            var y_val = s.length;
            str_val += '. ';
            for (var i = x_val + 1; i < y_val; i++) str_val += dg_val[n_val[i]] + ' ';
        }
        return str_val.replace(/\s+/g, ' ');
    }

    // Function to generate the PDF via html2canvas & jsPDF
    function generate(value) {
        var arr = value.split('_$#');
        var date = new Date();
        var day = String(date.getDate()).padStart(2, "0");
        var month = String(date.getMonth() + 1).padStart(2, "0");
        var dateofbirth = [];
        if (arr[5].includes("-")) {
            dateofbirth = arr[5].split('-');
        } else {
            dateofbirth = arr[5].split("/");
        }
        
        var year = date.getFullYear();
        var dmy = day + '-' + month + '-' + year;
        var wordYear = "";
        var str = dateofbirth[2];
        var num = parseInt(str);
        var dateArr = ['', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth',
            'Eleventh', 'Twelfth', 'Thirteenth', 'Fourteenth', 'Fifteenth', 'Sixteenth', 'Seventeenth', 'Eighteenth', 'Nineteenth', 'Twentieth',
            'Twenty First', 'Twenty Second', 'Twenty Third', 'Twenty Fourth', 'Twenty Fifth', 'Twenty Sixth', 'Twenty Seventh', 'Twenty Eighth', 'Twenty Ninth',
            'Thirtieth', 'Thirty First'];
        var monthArr = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        if (num > 1910 && num < 2000) {
            var str2 = str.slice(2, 4);
            wordYear = 'Nineteen ' + toWordsconver(str2);
        } else if (num >= 2000) {
            wordYear = toWordsconver(str);
        }
        var dateinWords = "[" + dateArr[parseInt(dateofbirth[0])] + " - " + monthArr[parseInt(dateofbirth[1])] + " - " + wordYear + "]";
        var semArr = ['', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth'];
        
        document.getElementById('name').innerHTML = arr[0];
        document.getElementById('pname').innerHTML = arr[1];
        document.getElementById('rel').innerHTML = arr[2] + ' - ' + arr[3] + ' - ' + arr[4];
        document.getElementById('dob').innerHTML = arr[5] + '  ' + dateinWords;
        document.getElementById('doj').innerHTML = arr[6];
        document.getElementById('course').innerHTML = arr[7];
        
        var semVal = parseInt(arr[8]);
        document.getElementById('sem').innerHTML = (semArr[semVal] ? semArr[semVal] : arr[8]) + " Semester";
        document.getElementById('quali').innerHTML = arr[9];
        document.getElementById('dues').innerHTML = arr[10];
        document.getElementById('ccom').innerHTML = arr[11];
        document.getElementById('apply').innerHTML = dmy;
        document.getElementById('leftd').innerHTML = arr[12];
        document.getElementById('reason').innerHTML = arr[13];
        document.getElementById('conduct').innerHTML = arr[14];
        document.getElementById('issue').innerHTML = dmy;
        document.getElementById('serialno').innerHTML = arr[16].toString().padStart(3, "00") + " / " + year.toString().substr(-2);
        
        // Show printable block briefly, render, then hide
        document.getElementById('cont').style.display = 'block';
        html2canvas(document.getElementById('cont'), {
            quality: 4,
            scale: 2
        }).then(function(canvas) {
            var img = canvas.toDataURL('image/jpeg', 1.0);
            var doc = new jsPDF('p', 'mm', 'legal', true);
            var width = doc.internal.pageSize.getWidth();
            var height = doc.internal.pageSize.getHeight();
            // Calculate proportional height to prevent stretching/distortion
            var imgHeight = (canvas.height * width) / canvas.width;
            doc.addImage(img, 'JPEG', 0, 0, width, imgHeight);
            doc.save(arr[15] + '_' + arr[0] + '.pdf');
        });
        document.getElementById('cont').style.display = 'none';
    }
    </script>
</head>
<body>

<?php include_once("navbar.php"); ?>

<main class="container-modern">
    <div class="page-header">
        <h1 class="page-title">TC Generation Panel</h1>
        <p class="page-subtitle">Search student records and export Transfer Certificates to PDF</p>
    </div>

    <?php
    // If unauthorized access redirection happened
    if (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
        echo '<div class="alert alert-danger">Access Denied: You do not have permissions to access that page.</div>';
    }
    ?>

    <div class="grid-2-1">
        <!-- Generate Panel -->
        <div class="card-modern">
            <h3 class="card-title">Generate Transfer Certificate</h3>
            <form action="generate.php" method="POST">
                <div class="form-group">
                    <label for="roll">Student Roll Number</label>
                    <input type="text" placeholder="e.g. 18cse001" name="roll" id="roll" required>
                </div>
                <button type="submit" name="buttons" class="btn btn-primary">
                    Generate PDF
                </button>
            </form>
        </div>

        <!-- Quick Info & Management Actions -->
        <div class="card-modern">
            <h3 class="card-title">System Actions</h3>
            
            <?php if ($user_role === 'admin'): ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <form action="generate.php" method="POST" onSubmit="return confirm('Are you sure you want to print certificates for ALL students? This might open multiple downloads.');">
                        <button type="submit" name="all" class="btn btn-outline btn-block">
                            Print All Certificates
                        </button>
                    </form>
                    
                    <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 8px 0;">
                    
                    <div class="alert alert-danger" style="margin-bottom: 8px; padding: 10px; font-size: 0.8rem;">
                        <strong>Warning:</strong> Deleting database records cannot be undone.
                    </div>
                    <form action="generate.php" method="POST" onSubmit="return confirm('CRITICAL WARNING: Are you absolutely sure you want to DELETE ALL student records? This action is permanent.');">
                        <button type="submit" name="delete_btn" class="btn btn-danger btn-block">
                            Delete All Data
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-info" style="margin: 0;">
                    <strong>Standard User Account:</strong> You have read-only access. You can search roll numbers and download generated PDF certificates.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Hidden Scoped Certificate Printing Layout -->
    <div id="cont" class="container">
        <div class="header">
            <div class="logo">
                <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="College Logo">
            </div>
            <div class="titles">
                <h1><?php echo htmlspecialchars($college['college_name']); ?></h1>
                <?php if(!empty($college['college_type'])): ?>
                    <h4><?php echo htmlspecialchars($college['college_type']); ?></h4>
                <?php endif; ?>
                <?php if(!empty($college['trust_info'])): ?>
                    <h5><?php echo htmlspecialchars($college['trust_info']); ?></h5>
                <?php endif; ?>
                <?php if(!empty($college['address'])): ?>
                    <h5><?php echo htmlspecialchars($college['address']); ?></h5>
                <?php endif; ?>
                <?php if(!empty($college['phone'])): ?>
                    <h5><?php echo htmlspecialchars($college['phone']); ?></h5>
                <?php endif; ?>
                <h2>Transfer Certificate</h2>
            </div>
        </div>

        <table class="table">
            <tr>
                <td>No. <span id="serialno"></span></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td class="wid">1. Name and Initials of the Student</td>
                <td class="colon">:</td>
                <td id="name" class="value"></td>
            </tr>
            <tr>
                <td class="wid">2. Name of Parent/Guardian</td>
                <td class="colon">:</td>
                <td id="pname" class="value"></td>
            </tr>
            <tr>
                <td class="wid">3. Nationality, Religion & Community</td>
                <td class="colon">:</td>
                <td id="rel" class="value"></td>
            </tr>
            <tr>
                <td class="wid">4. Date of Birth (In Words & Figures) as entered in the Admission Register</td>
                <td class="colon">:</td>
                <td id="dob" class="value"></td>
            </tr>
            <tr>
                <td class="wid">5. Date of Admission in this College [D/M/Y]</td>
                <td class="colon">:</td>
                <td id="doj" class="value"></td>
            </tr>
            <tr>
                <td class="wid">6. Class and Course of Study to which admitted</td>
                <td class="colon">:</td>
                <td id="course" class="value"></td>
            </tr>
            <tr>
                <td class="wid">7. Semester studied / completed at the Time of leaving [In Words]</td>
                <td class="colon">:</td>
                <td id="sem" class="value"></td>
            </tr>
            <tr>
                <td class="wid">8. Whether qualified to proceed to the next semester / class</td>
                <td class="colon">:</td>
                <td id="quali" class="value"></td>
            </tr>
            <tr>
                <td class="wid">9. Whether the student has paid all the dues to the College</td>
                <td class="colon">:</td>
                <td id="dues" class="value" style="text-transform: capitalize;"></td>
            </tr>
            <tr>
                <td class="wid">10. Whether he/she has completed the Course</td>
                <td class="colon">:</td>
                <td id="ccom" class="value" style="text-transform: capitalize;"></td>
            </tr>
            <tr>
                <td class="wid">11. Date on which application for Transfer Certificate was made by Student/Parent (OR) Guardian</td>
                <td class="colon">:</td>
                <td id="apply" class="value"></td>
            </tr>
            <tr>
                <td class="wid">12. Date on which the student left the College</td>
                <td class="colon">:</td>
                <td id="leftd" class="value"></td>
            </tr>
            <tr>
                <td class="wid">13. Reason for his / her leaving</td>
                <td class="colon">:</td>
                <td id="reason" class="value"></td>
            </tr>
            <tr>
                <td class="wid">14. Student's Conduct and Character</td>
                <td class="colon">:</td>
                <td id="conduct" class="value"></td>
            </tr>
            <tr>
                <td class="wid">15. Date of issue of Transfer Certificate</td>
                <td class="colon">:</td>
                <td id="issue" class="value"></td>
            </tr>
        </table>
        
        <table class="signatures-table">
            <tr>
                <td class="sig-col">Prepared by</td>
                <td class="sig-col text-center">Checked by</td>
                <td class="sig-col text-right">Principal</td>
            </tr>
        </table>
    </div>
</main>

<?php
if (isset($_POST['buttons'])) {
    if (isset($_POST['roll'])) {
        $roll = strtolower($_POST['roll']);
        $sql = "SELECT * FROM student WHERE student_roll_no='$roll';";
        $selectRes = $conn->query($sql);
        if ($selectRes && $selectRes->num_rows > 0) {
            $row = $selectRes->fetch_assoc();
            $values = $row['student_name'] . '_$#' . $row['parent_name'] . '_$#' . $row['nationality'] . '_$#' . $row['religion'] . '_$#' . $row['community'] . '_$#' . $row['date_of_birth'] . '_$#' . $row['date_of_join'] . '_$#' .
                $row['class_course'] . '_$#' . $row['sem_studied'] . '_$#' . $row['qualified'] . '_$#' . $row['paid_dues'] . '_$#' . $row['course_complete'] . '_$#' . $row['stud_left_date'] . '_$#' . $row['leave_reason'] . '_$#' .
                $row['conduct_char'] . '_$#' . $row['student_roll_no'] . '_$#' . $row['sno'];
            echo "<script>generate('$values');</script>";
        } else {
            echo "<script>alert('No student records found with Roll Number: " . htmlspecialchars($roll) . "')</script>";
        }
    }
} else if (isset($_POST['all']) && $user_role === 'admin') {
    $sql = "SELECT * FROM student";
    $selectRes = $conn->query($sql);
    if ($selectRes && $selectRes->num_rows > 0) {
        while ($row = $selectRes->fetch_assoc()) {
            $values = $row['student_name'] . '_$#' . $row['parent_name'] . '_$#' . $row['nationality'] . '_$#' . $row['religion'] . '_$#' . $row['community'] . '_$#' . $row['date_of_birth'] . '_$#' . $row['date_of_join'] . '_$#' .
                $row['class_course'] . '_$#' . $row['sem_studied'] . '_$#' . $row['qualified'] . '_$#' . $row['paid_dues'] . '_$#' . $row['course_complete'] . '_$#' . $row['stud_left_date'] . '_$#' . $row['leave_reason'] . '_$#' .
                $row['conduct_char'] . '_$#' . $row['student_roll_no'] . '_$#' . $row['sno'];
            echo "<script>generate('$values');</script>";
        }
    } else {
        echo "<script>alert('No data found to generate.')</script>";
    }
} else if (isset($_POST['delete_btn']) && $user_role === 'admin') {
    $sql = "DELETE FROM student";
    $countRes = $conn->query("SELECT COUNT(*) as count FROM student");
    $countRow = $countRes->fetch_assoc();
    if ($countRow['count'] > 0) {
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('All student database records have been deleted successfully.');</script>";
        } else {
            echo "<script>alert('Error clearing records: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('No student records available to delete.');</script>";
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