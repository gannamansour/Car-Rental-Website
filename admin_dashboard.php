
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        .action-buttons button {
            margin-right: 5px;
            padding: 5px 10px;
            cursor: pointer;
        }
        .action-buttons form {
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <div id="data-table">
            <?php
            include('db_connect.php');

            // أسماء الجداول
            $tables = ['customer', 'car', 'reservation', 'payment', 'office'];
            
            foreach ($tables as $table) {
                echo "<h2>" . ucfirst($table) . "</h2>";
                echo "<table><tr>";

                // استعلام لجلب البيانات من الجدول
                if ($table == 'reservation') {
                    // تعديل الاستعلام لربط بيانات الحجز مع تفاصيل العميل والعربة
                    $sql = "SELECT reservation.*, customer.Cust_name, car.Model 
                            FROM reservation 
                            LEFT JOIN customer ON reservation.Cust_Id = customer.Cust_Id 
                            LEFT JOIN car ON reservation.Car_Id = car.Car_Id 
                            ORDER BY reservation.Resv_Id DESC";
                } else {
                    // باقي الجداول يتم عرض البيانات كما هي
                    $sql = "SELECT * FROM $table";
                }
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    // عرض أسماء الأعمدة
                    while ($field = $result->fetch_field()) {
                        echo "<th>{$field->name}</th>";
                    }
                    echo "<th>Actions</th></tr>"; // عمود العمليات

                    // عرض بيانات الصفوف
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        foreach ($row as $key => $cell) {
                            echo "<td>$cell</td>";
                        }

                        // إضافة أزرار تعديل وحذف
                        echo "<td class='action-buttons'>
                            <form action='edit.php' method='post'>
                                <input type='hidden' name='table' value='$table'>
                                <input type='hidden' name='id' value='{$row[array_key_first($row)]}'>
                                <button type='submit'>Edit</button>
                            </form>
                            <form action='delete.php' method='post'>
                                <input type='hidden' name='table' value='$table'>
                                <input type='hidden' name='id' value='{$row[array_key_first($row)]}'>
                                <button type='submit' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</button>
                            </form>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<p>No data available in $table.</p>";
                }
                echo "</table>";
            }

            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>