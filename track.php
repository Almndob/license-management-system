<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Request - Commercial License Management System</title>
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
                    <li><a href="track.php" class="active"><i class="fas fa-search"></i> Track Request</a></li>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="main-content">
            <h1><i class="fas fa-search"></i> Track License Request</h1>
            
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-magnifying-glass"></i>
                    Search for Request
                </div>
                
                <div class="form-group">
                    <label for="tracking_number">Request Number or Commercial Registration Number</label>
                    <input type="text" id="tracking_number" class="form-control" 
                           placeholder="Enter Request Number (e.g., REQ000001) or Commercial Registration Number">
                </div>
                
                <div style="text-align: center;">
                    <button type="button" id="track_btn" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </div>
            </div>

            <!-- Search Results -->
            <div id="tracking_result"></div>

            <!-- Additional Information -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-info-circle"></i>
                    Important Information
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h4>Request Statuses</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.5rem;">
                                <span class="status-badge status-received">Received</span>
                                The request has been received and is awaiting review
                            </li>
                            <li style="margin-bottom: 0.5rem;">
                                <span class="status-badge status-reviewing">Under Review</span>
                                The request and documents are currently being reviewed
                            </li>
                            <li style="margin-bottom: 0.5rem;">
                                <span class="status-badge status-approved">Approved</span>
                                The request has been approved
                            </li>
                            <li style="margin-bottom: 0.5rem;">
                                <span class="status-badge status-rejected">Rejected</span>
                                The request has been rejected
                            </li>
                        </ul>
                    </div>
                    
                    <div class="col-md-6">
                        <h4>Search Tips</h4>
                        <ul>
                            <li>You can search using the Request Number you received upon submission</li>
                            <li>You can also search using the Commercial Registration Number</li>
                            <li>Ensure the number is entered correctly</li>
                            <li>If the request is not found, contact technical support</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Quick Statistics -->
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-chart-pie"></i>
                    Today's Statistics
                </div>
                
                <?php
                include 'includes/db_connection.php';
                
                try {
                    // Today's requests
                    $stmt = $pdo->query("SELECT COUNT(*) as today_requests FROM requests WHERE DATE(submission_date) = CURDATE()");
                    $today_requests = $stmt->fetch()['today_requests'];
                    
                    // Average processing time (estimated)
                    $avg_processing_time = "3-5 working days";
                    
                } catch(PDOException $e) {
                    $today_requests = 0;
                    $avg_processing_time = "Not Available";
                }
                ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <div style="text-align: center; padding: 1rem;">
                            <div style="font-size: 2rem; color: #3498db;">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <h3><?php echo $today_requests; ?></h3>
                            <p>Today's Requests</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div style="text-align: center; padding: 1rem;">
                            <div style="font-size: 2rem; color: #27ae60;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h3><?php echo $avg_processing_time; ?></h3>
                            <p>Average Processing Time</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Hail Region Municipality - All Rights Reserved</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Add listener for Enter key press in search field
        document.getElementById('tracking_number').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                trackRequest();
            }
        });

        // Clear results when text changes
        document.getElementById('tracking_number').addEventListener('input', function() {
            const resultDiv = document.getElementById('tracking_result');
            if (this.value.trim() === '') {
                resultDiv.innerHTML = '';
            }
        });

        // Add listener for search button click
        document.getElementById('track_btn').addEventListener('click', trackRequest);

        // Function to track request
        function trackRequest() {
            const trackingNumber = document.getElementById('tracking_number').value.trim();
            const resultDiv = document.getElementById('tracking_result');
            resultDiv.innerHTML = '<div class="loading-container"><div class="loading"></div> Searching...</div>';

            if (!trackingNumber) {
                resultDiv.innerHTML = '<div class="alert alert-danger">Please enter the Request Number or Commercial Registration Number.</div>';
                return;
            }

            const formData = new FormData();
            formData.append('tracking_number', trackingNumber);

            fetch('track_request.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayRequestDetails(data.request, resultDiv);
                } else {
                    resultDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<div class="alert alert-danger">Connection error. Please try again.</div>';
            });
        }

        // Function to display request details
        function displayRequestDetails(request, resultDiv) {
            const requestNumber = 'REQ' + String(request.id).padStart(6, '0');
            const statusClass = `status-${request.status.toLowerCase().replace(' ', '-')}`;
            
            resultDiv.innerHTML = `
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-file-alt"></i>
                        Request Details: ${requestNumber}
                    </div>
                    <table class="table">
                        <tr><th>Shop Name</th><td>${request.shop_name}</td></tr>
                        <tr><th>Activity Type</th><td>${request.activity_type}</td></tr>
                        <tr><th>Commercial Reg. No.</th><td>${request.commercial_reg_no}</td></tr>
                        <tr><th>License Owner</th><td>${request.owner_name}</td></tr>
                        <tr><th>Submission Date</th><td>${request.submission_date}</td></tr>
                        <tr><th>Status</th><td><span class="status-badge ${statusClass}">${request.status}</span></td></tr>
                    </table>
                </div>
            `;
        }
    </script>
</body>
</html>

<style>
.active {
    background-color: rgba(255,255,255,0.2) !important;
}

.row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.col-md-6 {
    min-width: 250px;
}

#tracking_result {
    margin-top: 2rem;
}

.status-badge {
    display: inline-block;
    margin-right: 0.5rem; /* Changed from margin-left for LTR */
    margin-bottom: 0.25rem;
}

.loading-container {
    text-align: center;
    padding: 2rem;
    font-size: 1.2rem;
    color: #3498db;
}
</style>
