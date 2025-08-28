<?php
include('db_connect.php');

// تحقق من إذا كان الطلب عبر POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // الحصول على البيانات من النموذج
    $car_id = $_POST['Car_Id'];
    $pickup = $_POST['Pickup_date'];
    $return = $_POST['Return_date'];

    // حساب الأيام بين تاريخ الاستلام وتاريخ العودة
    $Pickup_date = strtotime($pickup);
    $Return_date = strtotime($return);
    $days = ($Return_date - $Pickup_date) / (60 * 60 * 24);
    if ($days <= 0) {
        $days = 1; // الحد الأدنى هو يوم واحد
    }

    // جلب سعر السيارة من قاعدة البيانات
    $sql = "SELECT Price FROM car WHERE Car_Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $car = $result->fetch_assoc();

    $price_per_day = $car['Price'];
    $total_cost = $price_per_day * $days;
} else {
    // تعيين القيم الافتراضية إذا لم يتم إرسال البيانات عبر POST
    $total_cost = 0;
    $days = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="creative_styles.css">
</head>
<body>
    <div class="container">
        <h1>Payment Details</h1>
        <form action="process_payment.php" method="POST">
            <input type="hidden" name="Car_Id" value="<?= $car_id; ?>">
            <input type="hidden" name="Pickup_date" value="<?= $pickup; ?>">
            <input type="hidden" name="Return_date" value="<?= $return; ?>">
            <input type="hidden" name="Total_Amount" value="<?= $total_cost; ?>">
            <input type="hidden" name="total_days" value="<?= $days; ?>">
            
            <p>Total Amount to Pay: $<?= $total_cost; ?> for <?= $days; ?> day(s)</p>
            
            <label for="payment_method">Payment Method:</label>
            <select name="payment_method" id="payment_method" required>
                <option value="cash">Cash</option>
                <option value="visa">Visa</option>
            </select>
            
            <div id="visa_details" style="display:none;">
                <label for="ccv">CCV:</label>
                <input type="text" name="ccv">
                
                <label for="account_number">Account Number:</label>
                <input type="text" name="account_number">
            </div>

            <button type="submit">Submit Payment</button>
        </form>
    </div>

    <script>
        const paymentMethod = document.getElementById('payment_method');
        const visaDetails = document.getElementById('visa_details');

        paymentMethod.addEventListener('change', function() {
            if (paymentMethod.value === 'visa') {
                visaDetails.style.display = 'block';
            } else {
                visaDetails.style.display = 'none';
            }
        });
    </script>
</body>
</html>
