<?php

include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = $_POST['Car_Id'];
    $pickup = $_POST['Pickup_date'];
    $return = $_POST['Return_date'];
    $total_cost = $_POST['Total_Amount'];
    $days = (strtotime($return) - strtotime($pickup)) / (60 * 60 * 24);
    if ($days <= 0) {
        $days = 1; // Minimum 1 day rental if same day
    }
    $payment_method = $_POST['payment_method'];
    $ccv = $_POST['ccv'] ?? null;
    $account_number = $_POST['account_number'] ?? null;

    // Insert into Reservation table
    $sql = "INSERT INTO Reservation (Car_Id, Pickup_Date, Return_Date, total_days, Total_Amount, payment_method, ccv, account_number)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param('issidsss', $car_id, $pickup, $return, $days, $total_cost, $payment_method, $ccv, $account_number);

    if ($stmt->execute()) {
        echo "<div class='success'><h1>Payment Successful!</h1>";
        echo "<p>Your reservation has been made.</p></div>";
    } else {
        echo "<div class='error'><h1>Payment Failed!</h1>";
        echo "<p>Error: " . $stmt->error . "</p></div>";
    }

    $stmt->close();
    $conn->close();
}
?>
