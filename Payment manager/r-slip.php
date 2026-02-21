<?php
include('../db.php');

$payment_id = $_GET['id'] ?? null;

if (!$payment_id) {
    die("No payment ID provided.");
}

$query = "SELECT r.*, s.first_name, s.last_name 
          FROM regfee_payment r 
          JOIN students s ON r.student_id = s.id 
          WHERE r.id = '$payment_id'";

$result = $conn->query($query);
if (!$result || $result->num_rows === 0) {
    die("Payment not found.");
}

$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Bill</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
            font-size: 24px;
        }

        body {
            background: #f4f7fa;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .payment-slip {
            background: #fff;
            width: 600px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .payment-slip h2 {
            color: #003366;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        .payment-slip .details {
            margin-bottom: 25px;
        }

        .details p {
            font-size: 26px;
            color: #003366;
            margin-bottom: 10px;
        }

        .details span {
            font-weight: 500;
        }

        .payment-summary {
            margin-bottom: 25px;
        }

        .payment-summary table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .payment-summary table th,
        .payment-summary table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .payment-summary table th {
            background-color: #003366;
            color: white;
        }

        .payment-summary table td {
            background-color: #f9f9f9;
        }

        .payment-info {
            font-size: 24px;
            font-weight: bold;
            color: #003366;
            margin-top: 10px;
            text-align: right;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 18px;
            color: #aaa;
        }

        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        .buttons button {
            background-color: #003366;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 20px;
            margin: 5px;
            text-transform: uppercase;
        }

        .buttons button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="payment-slip">
        <h2>Payment Bill</h2>

        <div class="details">
            <p><strong>Student Id:</strong> <span><?= $data['student_id'] ?></span></p>
            <p><strong>Student Name:</strong> <span><?= $data['first_name'] . ' ' . $data['last_name'] ?></span></p>
            <p><strong>Grade:</strong> <span><?= $data['grade'] ?></span></p>
            <p><strong>Payment Date:</strong> <span><?= date("F j, Y", strtotime($data['paid_on'])) ?></span></p>
        </div>

        <div class="payment-summary">
            <p><strong>Registration Fee:</strong></p>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Fee</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Reg Fee</td>
                        <td>Rs.<?= number_format($data['total_fee'], 2) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="payment-info">
            <p><strong>Total Amount:</strong> Rs.<?= number_format($data['total_fee'], 2) ?></p>
            <p><strong>Amount Paid:</strong> Rs.<?= number_format($data['amount_paid'], 2) ?></p>
            <hr>
            <p><strong>Balance:</strong> Rs.<?= number_format($data['balance_due'], 2) ?></p>
        </div>

        <div class="footer">
            <p>Naithalama Higher Education Center</p>
            <p>Thank you for your payment!</p>
        </div>
    </div>

</body>
</html>
