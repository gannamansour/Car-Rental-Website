<?php
include('db_connect.php');

// استعلام لجلب السيارات المتاحة
$sql = "SELECT Car_Id, Model, Price, Image_URL FROM car";
$result = $conn->query($sql);

// تحقق من إذا كانت هناك سيارات في النتيجة
$car = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $car[] = [
            'id' => $row['Car_Id'],
            'model' => $row['Model'],
            'price' => $row['Price'],
            'image' => $row['Image_URL']
        ];
    }
} else {
    $error_message = "No cars available.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Cars</title>
    <link rel="stylesheet" href="available_cars.css">
</head>
<body>
    <div class="container">
        <h1>Available Cars</h1>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?= $error_message; ?></p>
        <?php else: ?>
            <div id="car-list">
                <?php foreach ($car as $c): ?>
                    <div class="car-item">
                        <img src="http://localhost/image/mostafa.jpg" alt="<?= $c['model']; ?>" width="200">
                        <h2><?= $c['model']; ?></h2>
                        <p>Price per day: $<?= $c['price']; ?></p>
                        <form action="rent_car.php" method="POST">
                            <input type="hidden" name="car_id" value="<?= $c['id']; ?>">
                            <button type="submit">Rent</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
