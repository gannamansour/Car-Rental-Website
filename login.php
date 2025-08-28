<?php
// تضمين الاتصال بقاعدة البيانات
include('db_connect.php');

// معالجة طلب تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Email = $_POST['Email'];
    $password = $_POST['Password'];

    // التحقق من البريد الإلكتروني في قاعدة البيانات
    $sql = "SELECT * FROM Customer WHERE Email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // التحقق من كلمة المرور
        if (password_verify($password, $row['Password'])) {
            header("Location: fetch_available_cars.php"); // إعادة التوجيه للصفحة المطلوبة
            exit();
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else if ($Email == "admin@gmail.com" && $password == "12345") {
        header("Location: admin_dashboard.php"); // إعادة التوجيه لصفحة المسؤول
        exit();
    } else {
        echo "<script>alert('User not found.');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login_style.css">
</head>
<body>
    <div class="form-container">
        <form method="POST" action="">
            <h2>Login</h2>
            <input type="email" name="Email" placeholder="Email" required>
            <input type="password" name="Password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>