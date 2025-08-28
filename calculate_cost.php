<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_id = $_POST['car_id'];
    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];

    // التحقق من صحة التواريخ
    if (empty($pickup_date) || empty($return_date)) {
        echo "<p style='color: red;'>Please select both dates.</p>";
        exit();
    }

    // حساب عدد الأيام
    $date1 = new DateTime($pickup_date);
    $date2 = new DateTime($return_date);
    $interval = $date1->diff($date2);
    $days = $interval->days;

    if ($days <= 0) {
        echo "<p style='color: red;'>Return date must be after pick-up date.</p>";
        exit();
    }

    // جلب سعر السيارة اليومي
    $sql = "SELECT Price FROM car WHERE Car_Id = '$car_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $car = $result->fetch_assoc();
        $daily_price = $car['Price'];
        $total_cost = $days * $daily_price;

        echo "Total Cost: $$total_cost for $days day(s)";
    } else {
        echo "<p style='color: red;'>Car not found.</p>";
    }
}
?>

