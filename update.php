<?php
include('db_connect.php');

// التحقق من أنه تم إرسال بيانات عبر POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['table']) && isset($_POST['id'])) {
        $table = $_POST['table'];  // اسم الجدول
        $id = $_POST['id'];  // ID السجل

        // الحصول على اسم العمود الأساسي (المفتاح الأول)
        $sql = "DESCRIBE $table";
        $result = $conn->query($sql);
        $primaryKey = '';
        
        // البحث عن العمود الأساسي
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                if ($row['Key'] == 'PRI') {
                    $primaryKey = $row['Field'];
                    break;
                }
            }
        }

        // تحضير الحقول المرسلة لتحديث السجل
        $updateFields = [];
        $updateValues = [];

        // استخدام foreach لتحضير الحقول المرسلة
        foreach ($_POST as $key => $value) {
            if ($key !== 'table' && $key !== 'id') {
                $updateFields[] = "$key = ?";
                $updateValues[] = $value;
            }
        }

        // تجهيز الاستعلام مع prepared statement
        $sql = "UPDATE $table SET " . implode(", ", $updateFields) . " WHERE $primaryKey = ?";
        $stmt = $conn->prepare($sql);

        // دمج القيم المحدثة في prepared statement
        $types = str_repeat('s', count($updateValues)) . 'i';  // تحديد أنواع البيانات، 's' تعني string و 'i' تعني integer
        $updateValues[] = $id;  // إضافة المعرف
        $stmt->bind_param($types, ...$updateValues);  // تمرير القيم بشكل آمن
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Record updated successfully!";
        } else {
            echo "No changes were made or error occurred.";
        }

        $stmt->close();
    }
}

// إعادة التوجيه إلى لوحة التحكم بعد التحديث
header("Location: admin_dashboard.php");
exit();
?>