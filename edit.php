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

        // استخدام prepared statement لجلب بيانات السجل من الجدول المحدد
        $sql = "SELECT * FROM $table WHERE $primaryKey = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);  // تحديد نوع البيانات، "i" تعني integer
        $stmt->execute();
        $result = $stmt->get_result();

        // إذا كانت هناك نتائج، نعرض السجل
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();  // جلب البيانات في مصفوفة
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
    <link rel="stylesheet" href="edit_record_styles.css">

</head>
<body>
    <h1>Edit Record in <?php echo ucfirst($table); ?></h1>
    <form action="update.php" method="post">
        <?php
        if (isset($row)) {
            // عرض الحقول لتعديل السجل
            foreach ($row as $key => $value) {
                // عرض الحقول بشكل ديناميكي
                echo "<label for='$key'>" . ucfirst($key) . "</label>";
                echo "<input type='text' name='$key' value='$value' required><br>";
            }
        }
        ?>
        <input type="hidden" name="table" value="<?php echo $table; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit">Update</button>
    </form>
</body>
</html>