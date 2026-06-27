<?php
include '../includes/db_connection.php';
include '../includes/functions.php';

check_admin_login();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    echo json_encode(['success' => false, 'message' => 'Incorrect request method']);
    exit;
}

$request_id = intval($_GET['id']);

if (empty($request_id)) {
    echo json_encode(['success' => false, 'message' => 'Request ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM requests WHERE id = ?");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch();
    
    if ($request) {
        // Format dates
        $request['submission_date'] = date('Y-m-d H:i', strtotime($request['submission_date']));
        $request['license_start_date'] = date('Y-m-d', strtotime($request['license_start_date']));
        $request['license_end_date'] = date('Y-m-d', strtotime($request['license_end_date']));
        
        // Translate status
        $request['status'] = translate_status($request['status']);
        
        echo json_encode([
            'success' => true, 
            'request' => $request
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Request not found'
        ]);
    }
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'System error occurred'
    ]);
}

function translate_status($status) {
    $translation = [
        'مستلم' => 'Received',
        'تحت التدقيق' => 'Under Review',
        'موافق عليه' => 'Approved',
        'مرفوض' => 'Rejected'
    ];
    return $translation[$status] ?? $status;
}
?>
