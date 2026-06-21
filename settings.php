<?php
include_once("session.php");
require_admin();
include_once("db_connection.php");

$success_msg = "";
$error_msg = "";

// Fetch current configuration
$config_sql = "SELECT * FROM college_config LIMIT 1";
$config_res = $conn->query($config_sql);
$college = $config_res->fetch_assoc();

if (isset($_POST['submit'])) {
    $college_name = $conn->real_escape_string($_POST['college_name']);
    $college_type = $conn->real_escape_string($_POST['college_type']);
    $trust_info = $conn->real_escape_string($_POST['trust_info']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $logo_path = $college['logo_path']; // Default to current logo path

    // Handle file upload
    if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['logo_file']['name'];
        $file_tmp = $_FILES['logo_file']['tmp_name'];
        $file_size = $_FILES['logo_file']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = array("png", "jpg", "jpeg", "svg");
        $allowed_mimes = array("image/png", "image/jpeg", "image/pjpeg", "image/svg+xml");
        
        // Validate extension and mime type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);

        if (!in_array($file_ext, $allowed_exts) || !in_array($mime_type, $allowed_mimes)) {
            $error_msg = "Invalid file type. Only PNG, JPG, JPEG, and SVG images are allowed.";
        } elseif ($file_size > 2 * 1024 * 1024) { // 2MB Limit
            $error_msg = "File is too large. Maximum size is 2MB.";
        } else {
            // Ensure uploads directory exists
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            // Create a unique name
            $new_logo_name = "uploads/logo_" . time() . "." . $file_ext;
            if (move_uploaded_file($file_tmp, $new_logo_name)) {
                // Delete the old custom logo if it's not the default 'logo.png'
                if (!empty($college['logo_path']) && $college['logo_path'] !== 'logo.png' && file_exists($college['logo_path'])) {
                    unlink($college['logo_path']);
                }
                $logo_path = $new_logo_name;
            } else {
                $error_msg = "Failed to upload logo image.";
            }
        }
    }

    if (empty($error_msg)) {
        // Update database configuration
        $update_sql = "UPDATE college_config SET 
            college_name = '$college_name', 
            college_type = '$college_type', 
            trust_info = '$trust_info', 
            address = '$address', 
            phone = '$phone', 
            logo_path = '$logo_path' 
            WHERE id = 1";
            
        if ($conn->query($update_sql) === TRUE) {
            $success_msg = "College configuration updated successfully!";
            
            // Refresh current state
            $config_res = $conn->query($config_sql);
            $college = $config_res->fetch_assoc();
        } else {
            $error_msg = "Error updating database: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title>College Settings | TC Generation System</title>
    <link rel="stylesheet" href="css/modern.css">
</head>
<body>

<?php include_once("navbar.php"); ?>

<main class="container-modern">
    <div class="page-header">
        <h1 class="page-title">College Settings</h1>
        <p class="page-subtitle">Configure details and branding for the Transfer Certificate header</p>
    </div>

    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
    <?php endif; ?>
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <div class="grid-2-1">
        <!-- Settings Form -->
        <div class="card-modern">
            <h3 class="card-title">Header Details</h3>
            <form action="settings.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="college_name">College Name</label>
                    <input type="text" name="college_name" id="college_name" value="<?php echo htmlspecialchars($college['college_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="college_type">College Type / Affiliation status</label>
                    <input type="text" name="college_type" id="college_type" placeholder="e.g. (Autonomous) or (Deemed)" value="<?php echo htmlspecialchars($college['college_type']); ?>">
                </div>

                <div class="form-group">
                    <label for="trust_info">Governing Trust Information</label>
                    <input type="text" name="trust_info" id="trust_info" placeholder="e.g. (Governed by Educational Trust)" value="<?php echo htmlspecialchars($college['trust_info']); ?>">
                </div>

                <div class="form-group">
                    <label for="address">Address line</label>
                    <textarea name="address" id="address" rows="3" required><?php echo htmlspecialchars($college['address']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="phone">Phone / Contact numbers</label>
                    <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($college['phone']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Upload New Logo</label>
                    <div class="file-upload-wrapper">
                        <span class="upload-icon">📁</span>
                        <p class="upload-text">Drag and drop or click to select image</p>
                        <input type="file" name="logo_file" id="logo_file" accept=".png, .jpg, .jpeg, .svg" onchange="previewFile()">
                    </div>
                    <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 4px; display: block;">Supports PNG, JPG, JPEG, and SVG. Max size: 2MB.</small>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                    <a href="generate.php" class="btn btn-outline">Cancel</a>
                    <button type="submit" name="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>

        <!-- Logo Preview -->
        <div>
            <div class="card-modern">
                <h3 class="card-title">Active Logo Preview</h3>
                <div class="logo-preview-card">
                    <?php 
                    $preview_logo = (!empty($college['logo_path']) && file_exists($college['logo_path'])) ? $college['logo_path'] : 'logo.png';
                    ?>
                    <img id="logo-preview" class="logo-preview-img" src="<?php echo htmlspecialchars($preview_logo); ?>?t=<?php echo time(); ?>" alt="College Logo">
                    <span id="logo-filename" style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars(basename($preview_logo)); ?></span>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function previewFile() {
    var preview = document.getElementById('logo-preview');
    var filename = document.getElementById('logo-filename');
    var file    = document.getElementById('logo_file').files[0];
    var reader  = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
        filename.textContent = file.name;
    }

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = "<?php echo htmlspecialchars($preview_logo); ?>";
        filename.textContent = "<?php echo htmlspecialchars(basename($preview_logo)); ?>";
    }
}
</script>
</body>
</html>
