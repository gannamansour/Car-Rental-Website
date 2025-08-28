<?php
// استرجاع البيانات من الرابط
$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;
$pickup_date = isset($_GET['pickup']) ? $_GET['pickup'] : '';
$return_date = isset($_GET['return']) ? $_GET['return'] : '';

// جلب تفاصيل السيارة من قاعدة البيانات
include('db_connect.php');
$sql = "SELECT * FROM car WHERE Car_Id = $car_id";
$result = $conn->query($sql);
$car = $result->fetch_assoc();

if (!$car) {
    die("Car not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Page</title>
    <link rel="stylesheet" href="creative_styles.css">
</head>
<body>
    <h1>Car Reservation</h1>
    <p><strong>Car Model:</strong> <?= $car['Model']; ?></p>
    <p><strong>Pick-up Date:</strong> <?= $pickup_date; ?></p>
    <p><strong>Return Date:</strong> <?= $return_date; ?></p>

    <!-- نموذج لتأكيد الحجز -->
    <form action="confirm_reservation.php" method="POST">
        <input type="hidden" name="car_id" value="<?= $car_id; ?>">
        <input type="hidden" name="pickup" value="<?= $pickup_date; ?>">
        <input type="hidden" name="return" value="<?= $return_date; ?>">
        <label for="customer_name">Name:</label>
        <input type="text" id="customer_name" name="customer_name" required>
        <button type="submit">Confirm Reservation</button>
    </form>
</body>
</html>