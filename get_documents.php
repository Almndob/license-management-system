<?php
include 'includes/db_connection.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صحيحة']);
    exit;
}

$request_id = intval($_GET['request_id']);

if (empty($request_id)) {
    echo json_encode(['success' => false, 'message' => 'رقم الطلب مطلوب']);
    exit;
}

try {
    // التحقق من وجود الطلب
    $stmt = $pdo->prepare("SELECT id FROM requests WHERE id = ?");
    $stmt->execute([$request_id]);
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => 'الطلب غير موجود']);
        exit;
    }
    
    // جلب المستندات
    $stmt = $pdo->prepare("SELECT file_name, file_path FROM documents WHERE request_id = ?");
    $stmt->execute([$request_id]);
    $documents = $stmt->fetchAll();
    
    if (count($documents) > 0) {
        echo json_encode([
            'success' => true, 
            'documents' => $documents
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'لا توجد مستندات لهذا الطلب'
        ]);
    }
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'حدث خطأ في النظام'
    ]);
}
?>
