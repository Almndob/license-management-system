<?php
/**
 * تحديث كلمة مرور المشرف تلقائيًا
 * Update Admin Password Automatically
 */

include 'includes/db_connection.php';
try {
    // إعداد البيانات
    $username = 'admin'; // اسم المستخدم الذي تريد تحديثه
    $new_password = 'admin123'; // كلمة المرور الجديدة

    // تشفير كلمة المرور الجديدة
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

    // تنفيذ التحديث
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username]);

    if ($stmt->rowCount() > 0) {
        echo "✅ تم تحديث كلمة مرور المستخدم ($username) بنجاح إلى: $new_password";
    } else {
        echo "⚠️ لم يتم العثور على المستخدم أو لم يحدث أي تغيير.";
    }

} catch (PDOException $e) {
    echo "❌ خطأ في قاعدة البيانات: " . $e->getMessage();
}
?>
