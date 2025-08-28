<
<?php
// التحقق من وجود القيم في الـ POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // التحقق من أن القيم موجودة في الـ POST
    if (isset($_POST['car_id']) && isset($_POST['pickup_date']) && isset($_POST['return_date']) && isset($_POST['payment_method']) && isset($_POST['customer_email'])) {
        $car_id = $_POST['car_id'];
        $pickup_date = $_POST['pickup_date'];
        $return_date = $_POST['return_date'];
        $payment_method = $_POST['payment_method'];
        $customer_email = $_POST['customer_email'];  // فرضًا أنك أضفت حقل البريد الإلكتروني للمستخدم

        // التأكد من أن التواريخ بتنسيق صحيح
        $pickup_date = date('Y-m-d', strtotime($pickup_date));  // تنسيق التاريخ
        $return_date = date('Y-m-d', strtotime($return_date));  // تنسيق التاريخ

        // التحقق من أن التواريخ صحيحة
        if ($pickup_date && $return_date && $return_date > $pickup_date) {
            // حساب عدد الأيام بين التواريخ
            $total_days = (strtotime($return_date) - strtotime($pickup_date)) / (60 * 60 * 24);

            // جلب سعر السيارة اليومي من قاعدة البيانات
            include('db_connect.php');
            $sql = "SELECT Model, Price FROM car WHERE Car_Id = '$car_id'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $car = $result->fetch_assoc();
                $model = $car['Model'];
                $daily_price = $car['Price'];

                // التحقق من وجود الحجز في نفس الفترة الزمنية
                $sql_check_availability = "SELECT * FROM reservation WHERE Car_Id = '$car_id' AND (
                    (Pickup_Date BETWEEN '$pickup_date' AND '$return_date') OR 
                    (Return_Date BETWEEN '$pickup_date' AND '$return_date')
                )";
                $result_check = $conn->query($sql_check_availability);

                if ($result_check->num_rows > 0) {
                    $error_message = "Sorry, this car is already reserved for the selected period.";
                } else {
                    // جلب Cust_Id بناءً على البريد الإلكتروني
                    $sql_customer = "SELECT Cust_Id FROM customer WHERE Email = '$customer_email'";
                    $result_customer = $conn->query($sql_customer);

                    if ($result_customer->num_rows > 0) {
                        $customer = $result_customer->fetch_assoc();
                        $cust_id = $customer['Cust_Id'];

                        // حساب التكلفة الإجمالية
                        $total_amount = $daily_price * $total_days;

                        // استعلام لإضافة الحجز إلى قاعدة البيانات مع Cust_Id و Total_Amount
                        $sql_insert = "INSERT INTO reservation (Car_Id, Pickup_Date, Return_Date, payment_method, Total_Amount, Total_Days, Cust_Id) 
                                       VALUES ('$car_id', '$pickup_date', '$return_date', '$payment_method', '$total_amount', '$total_days', '$cust_id')";

                        if ($conn->query($sql_insert) === TRUE) {
                            // رسالة نجاح
                            $success_message = "Reservation successful! Total cost: $" . $total_amount;
                        } else {
                            $error_message = "Error: " . $sql_insert . "<br>" . $conn->error;
                        }
                    } else {
                        $error_message = "Customer not found.";
                    }
                }
            } else {
                $error_message = "Car not found.";
            }
        } else {
            $error_message = "Invalid dates.";
        }
    } else {
        $error_message = "Please fill in all the fields.";
    }
} else {
    $error_message = "Invalid request.";
}

// جلب تفاصيل السيارة
include('db_connect.php');
if (isset($_POST['car_id'])) {
    $car_id = $_POST['car_id'];
    $sql = "SELECT Model, Price FROM car WHERE Car_Id = '$car_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $car = $result->fetch_assoc();
        $model = $car['Model'];
        $daily_price = $car['Price'];
    } else {
        $error_message = "Car not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Car</title>
    <link rel="stylesheet" href="rent_car.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .message {
            padding: 20px;
            margin: 10px 0;
            border: 1px solid;
            display: flex;
            justify-content: space-between;
        }
        .message.success {
            border-color: green;
            background-color: #d4edda;
            color: green;
        }
        .message.error {
            border-color: red;
            background-color: #f8d7da;
            color: red;
        }
        .message .close-btn {
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Complete Your Rent for <?= htmlspecialchars($model); ?></h1>
        
        <?php
        // عرض الرسالة إذا كانت موجودة
        if (isset($success_message)) {
            echo "<div class='message success'>{$success_message} <button class='close-btn' onclick='this.parentElement.style.display=\"none\";'>Close</button></div>";
        } elseif (isset($error_message)) {
            echo "<div class='message error'>{$error_message} <button class='close-btn' onclick='this.parentElement.style.display=\"none\";'>Close</button></div>";
        }
        ?>

        <form id="rentForm" method="POST" action="rent_car.php">
            <input type="hidden" name="car_id" id="car_id" value="<?= htmlspecialchars($car_id); ?>">

            <label for="pickup_date">Pick-up Date:</label>
            <input type="date" id="pickup_date" name="pickup_date" required>

            <label for="return_date">Return Date:</label>
            <input type="date" id="return_date" name="return_date" required>

            <label for="payment_method">Payment Method:</label>
            <select name="payment_method" id="payment_method" required>
                <option value="">Select Payment Method</option>
                <option value="Visa">Visa</option>
                <option value="Cash">Cash</option>
            </select>

            <label for="customer_email">Customer Email:</label>
            <input type="email" id="customer_email" name="customer_email" required>

            <p>Daily Price: $<?= $daily_price; ?></p>
            <p id="totalCost" style="font-weight: bold;">Total Cost: $0</p>

            <button type="submit" id="submitButton">Complete Reservation</button>
        </form>

        <div id="responseMessage"></div>
    </div>

    <script>
        $(document).ready(function () {
            // حساب التكلفة عند تغيير التواريخ
            $('#pickup_date, #return_date').on('change', function () {
                const pickupDate = $('#pickup_date').val();
                const returnDate = $('#return_date').val();
                const carId = $('#car_id').val();

                if (pickupDate && returnDate) {
                    $.ajax({
                        url: 'calculate_cost.php',
                        method: 'POST',
                        data: {
                            car_id: carId,
                            pickup_date: pickupDate,
                            return_date: returnDate
                        },
                        success: function (response) {
                            $('#totalCost').html(response);
                        },
                        error: function () {
                            $('#totalCost').html('<p style="color: red;">Error calculating cost.</p>');
                        }
                    });
                }
            });

            // التحقق من التوافر عند الضغط على Submit
            $('#submitButton').on('click', function () {
                const carId = $('#car_id').val();
                const pickupDate = $('#pickup_date').val();
                const returnDate = $('#return_date').val();
                const paymentMethod = $('#payment_method').val();
                const customerEmail = $('#customer_email').val();

                if (pickupDate && returnDate && paymentMethod && customerEmail) {
                    $.ajax({
                        url: 'check_availability.php',
                        method: 'POST',
                        data: {
                            car_id: carId,
                            pickup_date: pickupDate,
                            return_date: returnDate,
                            payment_method: paymentMethod,
                            customer_email: customerEmail
                        },
                        success: function (response) {
                            $('#responseMessage').html(response);
                        },
                        error: function () {
                            $('#responseMessage').html('<p style="color: red;">An error occurred. Please try again.</p>');
                        }
                    });
                } else {
                    $('#responseMessage').html('<p style="color: red;">Please fill in all fields.</p>');
                }
            });
        });
    </script>
</body>
</html>