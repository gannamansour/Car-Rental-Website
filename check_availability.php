

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // التحقق من وجود القيم في الـ POST
    if (isset($_POST['car_id']) && isset($_POST['pickup_date']) && isset($_POST['return_date']) && isset($_POST['customer_email'])) {
        $car_id = $_POST['car_id'];
        $pickup_date = $_POST['pickup_date'];
        $return_date = $_POST['return_date'];
        $customer_email = $_POST['customer_email'];

        // تنسيق التواريخ
        $pickup_date = date('Y-m-d', strtotime($pickup_date));
        $return_date = date('Y-m-d', strtotime($return_date));

        // التحقق من التواريخ
        if ($pickup_date && $return_date && $return_date > $pickup_date) {
            // الاتصال بقاعدة البيانات
            include('db_connect.php');

            // التحقق من توافر السيارة في نفس الفترة
            $sql_check_availability = "SELECT * FROM reservation 
                                       WHERE Car_Id = '$car_id' 
                                       AND ((Pickup_Date BETWEEN '$pickup_date' AND '$return_date') 
                                       OR (Return_Date BETWEEN '$pickup_date' AND '$return_date'))";
            $result_availability = $conn->query($sql_check_availability);

            // إذا كانت السيارة محجوزة في نفس الفترة
            if ($result_availability->num_rows > 0) {
                echo "Sorry, this car is already reserved for the selected dates.";
            } else {
                echo "This car is available for your selected dates.";
            }
        } else {
            echo "Invalid dates.";
        }
    } else {
        echo "Please fill in all fields.";
    }
}
?>
