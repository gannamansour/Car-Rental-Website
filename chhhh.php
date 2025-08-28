<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Method</title>
    <link rel="stylesheet" href="creative_styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            text-align: center;
            padding: 50px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 300px;
            margin: 0 auto;
        }
        h2 {
            color: #333;
        }
        button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Payment Method</h2>
        <button onclick="selectPaymentMethod('Cash')">Cash Payment</button>
        <button onclick="selectPaymentMethod('Visa')">Visa Payment</button>
    </div>

    <script>
        function selectPaymentMethod(method) {
            alert(`You have selected to pay via ${method}`);
            // You can add code here to save the payment method or redirect the user to a confirmation page
        }
    </script>
</body>
</html>
