<?php
include 'includes/db_connection.php';
include 'includes/functions.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize data
    $shop_name = sanitize_input($_POST['shop_name']);
    $activity_type = sanitize_input($_POST['activity_type']);
    $commercial_reg_no = sanitize_input($_POST['commercial_reg_no']);
    $owner_name = sanitize_input($_POST['owner_name']);
    $license_start_date = sanitize_input($_POST['license_start_date']);
    $license_end_date = sanitize_input($_POST['license_end_date']);
    
    // Validate data
    if (empty($shop_name) || empty($activity_type) || empty($commercial_reg_no) || 
        empty($owner_name) || empty($license_start_date) || empty($license_end_date)) {
        $message = 'Please fill in all required fields';
        $message_type = 'danger';
    } else {
        try {
            // Check for duplicate commercial registration number
            $stmt = $pdo->prepare("SELECT id FROM requests WHERE commercial_reg_no = ?");
            $stmt->execute([$commercial_reg_no]);
            
            if ($stmt->rowCount() > 0) {
                $message = 'Commercial Registration Number already exists';
                $message_type = 'danger';
            } else {
                // Insert request into database
                $stmt = $pdo->prepare("INSERT INTO requests (shop_name, activity_type, commercial_reg_no, owner_name, license_start_date, license_end_date) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$shop_name, $activity_type, $commercial_reg_no, $owner_name, $license_start_date, $license_end_date]);
                
                $request_id = $pdo->lastInsertId();
                
                // Handle file uploads
                if (isset($_FILES['documents']) && !empty($_FILES['documents']['name'][0])) {
                    $upload_success = true;
                    $upload_errors = [];
                    
                    for ($i = 0; $i < count($_FILES['documents']['name']); $i++) {
                        if ($_FILES['documents']['error'][$i] == 0) {
                            $file = [
                                'name' => $_FILES['documents']['name'][$i],
                                'type' => $_FILES['documents']['type'][$i],
                                'tmp_name' => $_FILES['documents']['tmp_name'][$i],
                                'error' => $_FILES['documents']['error'][$i],
                                'size' => $_FILES['documents']['size'][$i]
                            ];
                            
                            $upload_result = upload_file($file, $request_id);
                            
                            if ($upload_result['success']) {
                                // Save file info to database
                                $stmt = $pdo->prepare("INSERT INTO documents (request_id, file_name, file_path) VALUES (?, ?, ?)");
                                $stmt->execute([$request_id, $upload_result['filename'], $upload_result['path']]);
                            } else {
                                $upload_success = false;
                                $upload_errors[] = $upload_result['message'];
                            }
                        }
                    }
                }
                
                $request_number = generate_request_number($request_id);
                $message = "Request submitted successfully. Request Number: $request_number";
                $message_type = 'success';
                
                // Reset form
                $_POST = [];
            }
        } catch(PDOException $e) {
            $message = 'System error occurred. Please try again.';
            $message_type = 'danger';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>License Application - Commercial License Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-building"></i>
                Hail Region Municipality
            </div>
            <nav class="nav">
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="apply.php" class="active"><i class="fas fa-plus-circle"></i> Apply</a></li>
                    <li><a href="track.php"><i class="fas fa-search"></i> Track Request</a></li>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="main-content">
            <h1><i class="fas fa-plus-circle"></i> Commercial License Application</h1>
            
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="application-form">
                <!-- Shop Information -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-store"></i>
                        Commercial Shop Information
                    </div>
                    
                    <div class="form-group">
                        <label for="shop_name">Shop Name *</label>
                        <input type="text" id="shop_name" name="shop_name" class="form-control" 
                               value="<?php echo isset($_POST['shop_name']) ? htmlspecialchars($_POST['shop_name']) : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="activity_type">Commercial Activity Type *</label>
                        <select id="activity_type" name="activity_type" class="form-control" required>
                            <option value="">Select Activity Type</option>
                            <option value="Retail Trade" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Retail Trade') ? 'selected' : ''; ?>>Retail Trade</option>
                            <option value="Wholesale Trade" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Wholesale Trade') ? 'selected' : ''; ?>>Wholesale Trade</option>
                            <option value="Restaurants and Cafes" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Restaurants and Cafes') ? 'selected' : ''; ?>>Restaurants and Cafes</option>
                            <option value="Pharmacies" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Pharmacies') ? 'selected' : ''; ?>>Pharmacies</option>
                            <option value="Car Showrooms" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Car Showrooms') ? 'selected' : ''; ?>>Car Showrooms</option>
                            <option value="Workshops and Services" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Workshops and Services') ? 'selected' : ''; ?>>Workshops and Services</option>
                            <option value="Professional Services" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Professional Services') ? 'selected' : ''; ?>>Professional Services</option>
                            <option value="Other" <?php echo (isset($_POST['activity_type']) && $_POST['activity_type'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="commercial_reg_no">Commercial Registration Number *</label>
                        <input type="text" id="commercial_reg_no" name="commercial_reg_no" class="form-control" 
                               value="<?php echo isset($_POST['commercial_reg_no']) ? htmlspecialchars($_POST['commercial_reg_no']) : ''; ?>" 
                               required>
                    </div>
                </div>

                <!-- License Owner Information -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-user"></i>
                        License Owner Information
                    </div>
                    
                    <div class="form-group">
                        <label for="owner_name">Full Name *</label>
                        <input type="text" id="owner_name" name="owner_name" class="form-control" 
                               value="<?php echo isset($_POST['owner_name']) ? htmlspecialchars($_POST['owner_name']) : ''; ?>" 
                               required>
                    </div>
                </div>

                <!-- License Dates -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-calendar"></i>
                        License Dates
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="license_start_date">License Start Date *</label>
                            <input type="date" id="license_start_date" name="license_start_date" class="form-control" 
                                   value="<?php echo isset($_POST['license_start_date']) ? $_POST['license_start_date'] : ''; ?>" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="license_end_date">License End Date *</label>
                            <input type="date" id="license_end_date" name="license_end_date" class="form-control" 
                                   value="<?php echo isset($_POST['license_end_date']) ? $_POST['license_end_date'] : ''; ?>" 
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Upload Documents -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-upload"></i>
                        Required Documents
                    </div>
                    
                    <div class="form-group">
                        <label for="documents">Upload Documents</label>
                        <div class="file-upload">
                            <input type="file" id="documents" name="documents[]" multiple 
                                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            <label for="documents" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div>Click to select files</div>
                                <small>PDF, JPG, PNG, DOC (Max 5MB per file)</small>
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Required Documents:</strong>
                        <ul style="margin-top: 0.5rem;">
                            <li>Copy of Commercial Registration</li>
                            <li>Copy of National ID</li>
                            <li>Copy of Lease Contract or Ownership Deed</li>
                            <li>Civil Defense Certificate (if applicable)</li>
                            <li>Shop Drawing</li>
                        </ul>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions" style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane"></i>
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Hail Region Municipality - All Rights Reserved</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
