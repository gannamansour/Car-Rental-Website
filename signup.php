<?php
/*include('db_connect.php');  // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data using $_POST
    $cust_id = $_POST['Cust_Id'];
    $cust_name = $_POST['Cust_name'];
    $city = $_POST['City'];
    $age = $_POST['Age'];
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    // Check if all fields are filled out
    if (empty($cust_id) || empty($cust_name) || empty($city) || empty($age) || empty($email) || empty($password)) {
        echo "Please fill in all fields!";
    } else {
        // Encrypt the password using password_hash
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Use prepared statements to prevent SQL injection
        $sql = "INSERT INTO Customer (Cust_Id, Cust_name, City, Age, Email, Password) 
                VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // Bind parameters to the query
            $stmt->bind_param("ississ", $cust_id, $cust_name, $city, $age, $email, $hashed_password);

            // Execute the query
            if ($stmt->execute()) {
                echo "Account created successfully!";
            } else {
                echo "Error: " . $stmt->error;
            }

            //el edit ely ana 3mlto mn line 36 l line 40
            if ($conn->query($sql) === TRUE) {
                header("Location: ../available_cars.html");
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }


            // Close the statement
            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    }
}
$conn->close();
?>*/

// Include the database connection
$host = 'localhost';      // Database host (usually localhost)
$user = 'root';           // Database username
$password = '';           // Database password (usually empty for local server)
$dbname = 'project';      // Your database name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $cust_name = $_POST['Cust_name'];
    $city = $_POST['City'];
    $age = $_POST['Age'];
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    // Check if all fields are filled out
    if (empty($cust_name) || empty($city) || empty($age) || empty($email) || empty($password)) {
        echo "Please fill in all fields!";
    } else {
        // Check if the email already exists in the database
        $sql_check_email = "SELECT * FROM Customer WHERE Email = ?";
        if ($stmt_check = $conn->prepare($sql_check_email)) {
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            $stmt_check->store_result();
            
            if ($stmt_check->num_rows > 0) {
                echo "Email is already registered!";
            } else {
                // Encrypt the password using password_hash
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert the data into the database
                $sql = "INSERT INTO Customer (Cust_name, City, Age, Email, Password) VALUES (?, ?, ?, ?, ?)";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("ssiss", $cust_name, $city, $age, $email, $hashed_password);

                    if ($stmt->execute()) {
                        echo "Account created successfully!";
                        header("Location: ../fetch_available_cars.php"); // Redirect after successful registration
                        exit();
                    } else {
                        echo "Error executing statement: " . $stmt->error;
                    }

                    $stmt->close();
                } else {
                    echo "Error preparing statement: " . $conn->error;
                }
            }

            $stmt_check->close();
        } else {
            echo "Error checking email: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="signup_style.css">
</head>
<body>
    <div class="form-container">
        <form method="POST" action="">
            <h2>Sign Up</h2>
            <input type="text" name="Cust_name" placeholder="Customer Name" required>
            <input type="text" name="City" placeholder="City" required>
            <input type="number" name="Age" placeholder="Age" required>
            <input type="email" name="Email" placeholder="Email" required>
            <input type="password" name="Password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
