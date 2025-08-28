<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // التحقق من وجود البيانات المرسلة
    if (!isset($_POST['table']) || !isset($_POST['id'])) {
        die("Invalid request. Table or ID missing.");
    }

    // الحصول على اسم الجدول والمعرف الأساسي
    $table = $_POST['table']; // اسم الجدول
    $id = $_POST['id']; // معرف الصف

    // التحقق من صحة اسم الجدول والمعرف
    $table = $conn->real_escape_string($table); // حماية من إدخال ضار
    $id = $conn->real_escape_string($id); // حماية من إدخال ضار

    // إيقاف فحص القيود مؤقتًا
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");

    // جلب اسم العمود الأساسي (أول عمود في الجدول)
    $sql = "SHOW COLUMNS FROM $table";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $primaryKey = $result->fetch_assoc()['Field']; // أول عمود
    } else {
        die("Failed to fetch table schema or invalid table name.");
    }

    // استعلام الحذف
    $sql = "DELETE FROM $table WHERE $primaryKey = '$id'";
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully.";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    // إعادة فحص القيود
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
}

// إعادة التوجيه إلى صفحة لوحة التحكم
header("Location: admin_dashboard.php");
exit();
?>