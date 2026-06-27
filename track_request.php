<?php
include 'includes/db_connection.php';
include 'includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Incorrect request method']);
    exit;
}

$tracking_number = sanitize_input($_POST['tracking_number']);

if (empty($tracking_number)) {
    echo json_encode(['success' => false, 'message' => 'Please enter the Request Number or Commercial Registration Number']);
    exit;
}

try {
    // Search by Request ID or Commercial Registration Number
    $sql = "SELECT * FROM requests WHERE id = ? OR commercial_reg_no = ?";
    
    // If the number starts with REQ, extract the actual ID
    if (strpos(strtoupper($tracking_number), 'REQ') === 0) {
        $request_id = intval(substr($tracking_number, 3));
        $sql = "SELECT * FROM requests WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$request_id]);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tracking_number, $tracking_number]);
    }
    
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
            'request' => $request,
            'message' => 'Request found'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'No request found with this number. Please ensure the entered number is correct.'
        ]);
    }
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'System error occurred. Please try again.'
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
