<?php
// ملف الدوال المساعدة
// Helper Functions File

// دالة تنظيف البيانات
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// دالة التحقق من تسجيل الدخول
function check_admin_login() {
    session_start();
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: ../login.php");
        exit();
    }
}

// دالة رفع الملفات
function upload_file($file, $request_id) {
    $target_dir = "uploads/";
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed_extensions = array("pdf", "jpg", "jpeg", "png", "doc", "docx");
    
    if (!in_array($file_extension, $allowed_extensions)) {
        return array("success" => false, "message" => "نوع الملف غير مسموح");
    }
    
    if ($file["size"] > 5000000) { // 5MB
        return array("success" => false, "message" => "حجم الملف كبير جداً");
    }
    
    $new_filename = $request_id . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return array("success" => true, "filename" => $file["name"], "path" => $target_file);
    } else {
        return array("success" => false, "message" => "خطأ في رفع الملف");
    }
}

// دالة تحويل حالة الطلب إلى اللون المناسب
function get_status_color($status) {
    switch($status) {
        case 'مستلم':
            return 'primary';
        case 'تحت التدقيق':
            return 'warning';
        case 'موافق عليه':
            return 'success';
        case 'مرفوض':
            return 'danger';
        default:
            return 'secondary';
    }
}

// دالة تنسيق التاريخ
function format_date($date) {
    return date('Y-m-d', strtotime($date));
}

// دالة إنشاء رقم طلب فريد
function generate_request_number($id) {
    return "REQ" . str_pad($id, 6, "0", STR_PAD_LEFT);
}
?>
