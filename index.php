<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commercial License Management System - Hail Region Municipality</title>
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
                    <li><a href="apply.php"><i class="fas fa-plus-circle"></i> Apply</a></li>
                    <li><a href="track.php"><i class="fas fa-search"></i> Track Request</a></li>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1><i class="fas fa-certificate"></i> Commercial License Management System</h1>
            <p>An advanced electronic service for submitting and tracking commercial license applications easily and quickly</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <div class="main-content">
            <div class="row">
                <!-- Quick Services -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-title">
                            <i class="fas fa-plus-circle text-primary"></i>
                            Submit New Application
                        </div>
                        <p>Submit a new commercial license application or renew an existing one with simple and quick steps.</p>
                        <a href="apply.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i>
                            Start Now
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-title">
                            <i class="fas fa-search text-warning"></i>
                            Track Your Request
                        </div>
                        <p>Follow the status of your request and processing stages using the request number or commercial registration number.</p>
                        <a href="track.php" class="btn btn-warning">
                            <i class="fas fa-arrow-right"></i>
                            Track Now
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-title">
                            <i class="fas fa-info-circle text-success"></i>
                            Important Information
                        </div>
                        <p>Learn about the requirements and necessary documents for submitting a commercial license application.</p>
                        <a href="#requirements" class="btn btn-success">
                            <i class="fas fa-arrow-right"></i>
                            Read More
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Requirements and Documents -->
        <div class="main-content" id="requirements">
            <h2><i class="fas fa-list-check"></i> Required Documents and Requirements</h2>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-title">Required Documents</div>
                        <ul style="list-style-type: none; padding: 0;">
                            <li><i class="fas fa-check text-success"></i> Copy of Commercial Registration</li>
                            <li><i class="fas fa-check text-success"></i> Copy of National ID</li>
                            <li><i class="fas fa-check text-success"></i> Copy of Lease Contract or Ownership Deed</li>
                            <li><i class="fas fa-check text-success"></i> Civil Defense Certificate (if applicable)</li>
                            <li><i class="fas fa-check text-success"></i> Shop Drawing</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-title">Types of Commercial Activities</div>
                        <ul style="list-style-type: none; padding: 0;">
                            <li><i class="fas fa-store text-primary"></i> Retail Trade</li>
                            <li><i class="fas fa-utensils text-primary"></i> Restaurants and Cafes</li>
                            <li><i class="fas fa-pills text-primary"></i> Pharmacies</li>
                            <li><i class="fas fa-car text-primary"></i> Car Showrooms</li>
                            <li><i class="fas fa-tools text-primary"></i> Workshops and Services</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="main-content">
            <h2><i class="fas fa-chart-bar"></i> System Statistics</h2>
            
            <div class="row">
                <?php
                include 'includes/db_connection.php';
                
                try {
                    // Total requests
                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM requests");
                    $total_requests = $stmt->fetch()['total'];
                    
                    // Approved requests
                    $stmt = $pdo->query("SELECT COUNT(*) as approved FROM requests WHERE status = 'موافق عليه'");
                    $approved_requests = $stmt->fetch()['approved'];
                    
                    // Pending requests
                    $stmt = $pdo->query("SELECT COUNT(*) as pending FROM requests WHERE status IN ('مستلم', 'تحت التدقيق')");
                    $pending_requests = $stmt->fetch()['pending'];
                    
                    // Rejected requests
                    $stmt = $pdo->query("SELECT COUNT(*) as rejected FROM requests WHERE status = 'مرفوض'");
                    $rejected_requests = $stmt->fetch()['rejected'];
                    
                } catch(PDOException $e) {
                    $total_requests = $approved_requests = $pending_requests = $rejected_requests = 0;
                }
                ?>
                
                <div class="col-md-3">
                    <div class="card text-center">
                        <div style="font-size: 2rem; color: #3498db;">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3><?php echo $total_requests; ?></h3>
                        <p>Total Requests</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div style="font-size: 2rem; color: #27ae60;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3><?php echo $approved_requests; ?></h3>
                        <p>Approved Requests</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div style="font-size: 2rem; color: #f39c12;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3><?php echo $pending_requests; ?></h3>
                        <p>Under Review</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div style="font-size: 2rem; color: #e74c3c;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h3><?php echo $rejected_requests; ?></h3>
                        <p>Rejected Requests</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Hail Region Municipality - All Rights Reserved</p>
            <p>Electronic Commercial License Management System</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

<style>
.row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.col-md-3 {
    min-width: 200px;
}

.col-md-4 {
    min-width: 250px;
}

.col-md-6 {
    min-width: 300px;
}

.text-center {
    text-align: center;
}

.text-primary { color: #3498db !important; }
.text-success { color: #27ae60 !important; }
.text-warning { color: #f39c12 !important; }
.text-danger { color: #e74c3c !important; }

ul li {
    margin-bottom: 0.5rem;
    padding: 0.25rem 0;
}
</style>
