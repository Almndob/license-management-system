<?php
include '../includes/db_connection.php';
include '../includes/functions.php';

check_admin_login();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Incorrect request method']);
    exit;
}

$request_id = intval($_POST['request_id']);
$status = sanitize_input($_POST['status']);

if (empty($request_id) || empty($status)) {
    echo json_encode(['success' => false, 'message' => 'Incomplete data']);
    exit;
}

// Translate status for database
$status_for_db = translate_status_to_arabic($status);

// Validate status
$valid_statuses = ['مستلم', 'تحت التدقيق', 'موافق عليه', 'مرفوض'];
if (!in_array($status_for_db, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

try {
    // Check if request exists
    $stmt = $pdo->prepare("SELECT id FROM requests WHERE id = ?");
    $stmt->execute([$request_id]);
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => 'Request not found']);
        exit;
    }
    
    // Update request status
    $stmt = $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?");
    $stmt->execute([$status_for_db, $request_id]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Request status updated successfully',
        'new_status' => $status
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'System error occurred'
    ]);
}

function translate_status_to_arabic($status) {
    $translation = [
        'Received' => 'مستلم',
        'Under Review' => 'تحت التدقيق',
        'Approved' => 'موافق عليه',
        'Rejected' => 'مرفوض'
    ];
    return $translation[$status] ?? $status;
}
?>
