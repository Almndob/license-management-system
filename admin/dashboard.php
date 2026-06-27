<?php
include '../includes/db_connection.php';
include '../includes/functions.php';

check_admin_login();

// Fetch statistics
try {
    $stats = [];
    
    // Total requests
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM requests");
    $stats['total'] = $stmt->fetch()['total'];
    
    // Requests by status
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM requests GROUP BY status");
    while ($row = $stmt->fetch()) {
        $stats[$row['status']] = $row['count'];
    }
    
    // Today's requests
    $stmt = $pdo->query("SELECT COUNT(*) as today FROM requests WHERE DATE(submission_date) = CURDATE()");
    $stats['today'] = $stmt->fetch()['today'];
    
    // Fetch all requests
    $stmt = $pdo->query("SELECT * FROM requests ORDER BY submission_date DESC");
    $requests = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $stats = ['total' => 0, 'today' => 0];
    $requests = [];
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Commercial License Management System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
<style>
.active {
    background-color: rgba(255,255,255,0.2) !important;
}

.welcome-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    text-align: center;
}

.welcome-section h1 {
    margin-bottom: 0.5rem;
    font-size: 2rem;
}

.stats-section {
    margin-bottom: 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-info h3 {
    font-size: 2rem;
    margin: 0;
    color: #2c3e50;
}

.stat-info p {
    margin: 0;
    color: #7f8c8d;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.table-responsive {
    overflow-x: auto;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
}

.status-dropdown {
    min-width: 120px;
}

.status-select {
    padding: 0.25rem;
    border: 1px solid #ddd;
    border-radius: 3px;
    font-size: 0.875rem;
    width: 100%;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .table-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        text-align: center;
        flex-direction: column;
    }
}
</style>

</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-shield-alt"></i>
                Admin Dashboard
            </div>
            <nav class="nav">
                <ul>
                    <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Main Website</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Welcome -->
        <div class="welcome-section">
            <h1><i class="fas fa-user-tie"></i> Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h1>
            <p>Commercial License Management System Dashboard - Hail Region Municipality</p>
            <div id="current-datetime" style="color: #666; font-size: 0.9rem;"></div>
        </div>

        <!-- Statistics -->
        <div class="stats-section">
            <h2><i class="fas fa-chart-bar"></i> Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="color: #3498db;">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Requests</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="color: #f39c12;">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['today']; ?></h3>
                        <p>Today's Requests</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="color: #27ae60;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo isset($stats['Approved']) ? $stats['Approved'] : 0; ?></h3>
                        <p>Approved Requests</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="color: #e74c3c;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo isset($stats['Rejected']) ? $stats['Rejected'] : 0; ?></h3>
                        <p>Rejected Requests</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Requests Table -->
        <div class="main-content">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Requests</h2>
                <div class="table-actions">
                    <button onclick="location.reload()" class="btn btn-secondary">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>

            <?php if (empty($requests)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    No requests currently in the system.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Request No.</th>
                                <th>Shop Name</th>
                                <th>Activity Type</th>
                                <th>Commercial Reg. No.</th>
                                <th>License Owner</th>
                                <th>Submission Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td><?php echo generate_request_number($request['id']); ?></td>
                                    <td><?php echo htmlspecialchars($request['shop_name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['activity_type']); ?></td>
                                    <td><?php echo htmlspecialchars($request['commercial_reg_no']); ?></td>
                                    <td><?php echo htmlspecialchars($request['owner_name']); ?></td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($request['submission_date'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo 'status-' . str_replace(' ', '-', strtolower(get_status_color($request['status']))); ?>">
                                            <?php echo $request['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button onclick="viewDetails(<?php echo $request['id']; ?>)" 
                                                    class="btn btn-primary btn-sm" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <button onclick="viewDocuments(<?php echo $request['id']; ?>)" 
                                                    class="btn btn-secondary btn-sm view-docs-btn" 
                                                    data-request-id="<?php echo $request['id']; ?>" title="View Documents">
                                                <i class="fas fa-file"></i>
                                            </button>
                                            
                                            <div class="status-dropdown">
                                                <select onchange="updateStatus(<?php echo $request['id']; ?>, this.value)" 
                                                        class="status-select">
                                                    <option value="">Change Status</option>
                                                    <option value="Received" <?php echo $request['status'] == 'Received' ? 'selected' : ''; ?>>Received</option>
                                                    <option value="Under Review" <?php echo $request['status'] == 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                                    <option value="Approved" <?php echo $request['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                                    <option value="Rejected" <?php echo $request['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Details Modal -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <span class="modal-close">&times;</span>
            <div class="modal-body">
                <!-- Content will be filled by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Documents Modal -->
    <div id="documentModal" class="modal">
        <div class="modal-content">
            <span class="modal-close">&times;</span>
            <h3>Attached Documents</h3>
            <div class="modal-body">
                <!-- Content will be filled by JavaScript -->
            </div>
        </div>
    </div>

    <script src="../js/script.js"></script>
    <script>
        // View request details
        function viewDetails(requestId) {
            fetch(`get_request_details.php?id=${requestId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayRequestDetails(data.request);
                } else {
                    showAlert('Error fetching details', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Connection error', 'danger');
            });
        }

        // Display request details in modal
        function displayRequestDetails(request) {
            const modal = document.getElementById('detailsModal');
            const modalBody = modal.querySelector('.modal-body');
            
            modalBody.innerHTML = `
                <h3>Request Details ${generateRequestNumber(request.id)}</h3>
                <table class="table">
                    <tr><th>Shop Name</th><td>${request.shop_name}</td></tr>
                    <tr><th>Activity Type</th><td>${request.activity_type}</td></tr>
                    <tr><th>Commercial Reg. No.</th><td>${request.commercial_reg_no}</td></tr>
                    <tr><th>License Owner</th><td>${request.owner_name}</td></tr>
                    <tr><th>License Start Date</th><td>${request.license_start_date}</td></tr>
                    <tr><th>License End Date</th><td>${request.license_end_date}</td></tr>
                    <tr><th>Submission Date</th><td>${request.submission_date}</td></tr>
                    <tr><th>Request Status</th><td><span class="status-badge status-${request.status.toLowerCase().replace(' ', '-')}">${request.status}</span></td></tr>
                </table>
            `;
            
            modal.style.display = 'block';
        }

        // View documents
        function viewDocuments(requestId) {
            fetch(`get_documents.php?request_id=${requestId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayDocuments(data.documents);
                } else {
                    showAlert(data.message || 'Error fetching documents', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Connection error', 'danger');
            });
        }

        // Display documents in modal
        function displayDocuments(documents) {
            const modal = document.getElementById('documentModal');
            const modalBody = modal.querySelector('.modal-body');
            
            if (documents.length === 0) {
                modalBody.innerHTML = '<p>No documents attached for this request.</p>';
            } else {
                let html = '<div class="documents-list">';
                documents.forEach(doc => {
                    html += `
                        <div class="document-item">
                            <i class="fas fa-file"></i>
                            <span>${doc.file_name}</span>
                            <a href="${doc.file_path}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    `;
                });
                html += '</div>';
                modalBody.innerHTML = html;
            }
            
            modal.style.display = 'block';
        }

        // Update request status
        function updateStatus(requestId, status) {
            if (!status) return;
            
            const formData = new FormData();
            formData.append('request_id', requestId);
            formData.append('status', status);
            
            fetch('update_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Connection error', 'danger');
            });
        }

        // Generate request number
        function generateRequestNumber(id) {
            return 'REQ' + String(id).padStart(6, '0');
        }

        // Show alert
        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = message;
            
            const container = document.querySelector('.container');
            container.insertBefore(alertDiv, container.firstChild);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // Close modals
        document.querySelectorAll('.modal-close').forEach(closeBtn => {
            closeBtn.addEventListener('click', function() {
                this.closest('.modal').style.display = 'none';
            });
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });

        // Update current date and time
        function updateDateTime() {
            const now = new Date();
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric', 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('current-datetime').textContent = now.toLocaleDateString('en-US', options);
        }

        // Update time every second
        setInterval(updateDateTime, 1000);
        updateDateTime();
    </script>
</body>
</html>
