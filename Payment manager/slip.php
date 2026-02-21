<?php
include('../db.php'); // Connection using $conn

$payment_id = $_GET['id'] ?? null;

if (!$payment_id) {
    die("No payment ID provided.");
}

// Get classfee data using payment ID
$classfeeQuery = "SELECT student_id, total_fee, amount_paid, balance_due, paid_on, grade, months FROM classfee WHERE id = '$payment_id'";

$classfeeResult = $conn->query($classfeeQuery);

if (!$classfeeResult || $classfeeResult->num_rows === 0) {
    die("Class fee details not found.");
}

$classfeeData = $classfeeResult->fetch_assoc();
$studentId = $classfeeData['student_id'];
$totalFee = $classfeeData['total_fee'];
$amountPaid = $classfeeData['amount_paid'];
$balanceDue = $classfeeData['balance_due'];
$paidOn = $classfeeData['paid_on'];
$grade = $classfeeData['grade'];
$month = $classfeeData['months'];


// Get student name from students table
$studentQuery = "SELECT first_name, last_name FROM students WHERE id = '$studentId'";
$studentResult = $conn->query($studentQuery);

if (!$studentResult || $studentResult->num_rows === 0) {
    die("Student not found.");
}

$studentData = $studentResult->fetch_assoc();
$studentName = $studentData['first_name'] . ' ' . $studentData['last_name'];

// Get subjects from classfee_subjects table
$subjectsQuery = "SELECT subject_name FROM classfee_subjects WHERE classfee_id = '$payment_id'";
$subjectsResult = $conn->query($subjectsQuery);

$subjects = [];
if ($subjectsResult && $subjectsResult->num_rows > 0) {
    while ($row = $subjectsResult->fetch_assoc()) {
        $subjects[] = $row['subject_name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Bill</title>
    <style>
        /* Your existing CSS - unchanged */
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

        .total,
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
            font-size: 20px;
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
            font-size: 16px;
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
            <p><strong>Student Id:</strong> <?php echo $studentId; ?></p>
            <p><strong>Student Name:</strong> <?php echo $studentName; ?></p>
            <p><strong>Grade:</strong> <?php echo $grade; ?></p>
            <p><strong>Month:</strong> <?php echo $month; ?></p>

            <p><strong>Payment Date:</strong> <?php echo date("F j, Y", strtotime($paidOn)); ?></p>
        </div>

        <div class="payment-summary">
            <p><strong>Class Fee:</strong></p>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Fee</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?php echo $subject; ?></td>
                            <td>Rs.<?php echo number_format($totalFee / max(count($subjects), 1), 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="payment-info">
            <p><strong>Total Amount:</strong> Rs.<?php echo number_format($totalFee, 2); ?></p>
            <p><strong>Amount Paid:</strong> Rs.<?php echo number_format($amountPaid, 2); ?></p>
            <hr>
            <p><strong>Balance:</strong> Rs.<?php echo number_format($balanceDue, 2); ?></p>
        </div>

        <div class="footer">
            <p>Naithalama Higher Education Center</p>
            <p>Thank you for your payment!</p>
        </div>

    </div>

    <script>
    window.onload = function () {
        window.print();
    };
</script>


</body>

</html>
