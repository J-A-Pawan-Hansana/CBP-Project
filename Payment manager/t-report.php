<?php
require_once '../db.php';

$teacher_id = $_GET['id'] ?? '';


$query = "SELECT p.*, t.first_name, t.last_name 
          FROM payroll p
          JOIN teachers t ON p.teacher_id = t.id
          WHERE p.teacher_id = '$teacher_id'";

$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    die("No payroll records found for Teacher ID: $teacher_id");
}

$payroll_rows = [];
$total_last_month_fee = 0;
$total_paid_fee = 0;
$total_unpaid_fee = 0;
$teacher_name = '';
$payroll_type = '';
$from_date = '';
$to_date = '';

while ($row = mysqli_fetch_assoc($result)) {
    $payroll_rows[] = $row;
    $total_last_month_fee += $row['fee_per_student'] * $row['last_month_fee'];
    $total_paid_fee += $row['fee_per_student'] * $row['paid_students'];
    $total_unpaid_fee += $row['fee_per_student'] * $row['unpaid_students'];

    if ($teacher_name === '') {
        $teacher_name = $row['first_name'] . ' ' . $row['last_name'];
        $payroll_type = $row['payroll_type'];
        $from_date = $row['from_date'];
        $to_date = $row['to_date'];
    }
}

$deduction = ($total_paid_fee + $total_last_month_fee)  * 0.20;
$net_salary = ($total_paid_fee + $total_last_month_fee) - $deduction;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Payslip Report</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .payslip-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 1100px;
            border: 3px solid #003366;
        }

        h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 20px;
            font-size: 36px;
            text-transform: uppercase;
        }

        .details {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            border-bottom: 2px solid #003366;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .details p {
            width: 48%;
            font-size: 26px;
            margin: 5px 0;
        }

        .details span {
            font-weight: bold;
            color: #003366;
        }

        .grade-salary {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        .grade-salary th, .grade-salary td {
            padding: 10px;
            text-align: left;
            border: 1px solid #003366;
        }

        .grade-salary th {
            background-color: #003366;
            color: white;
        }

        .net-pay {
            text-align: right;
            font-size: 26px;
            margin-top: 20px;
            font-weight: bold;
            color: #003366;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .close-btn {
            width: 200px;
            padding: 12px;
            background: #003366;
            color: white;
            border: none;
            font-size: 20px;
            border-radius: 8px;
            cursor: pointer;
            text-transform: uppercase;
            font-weight: bold;
        }

        .close-btn:hover {
            background: #0056b3;
        }
  </style>
</head>
<body>

<div class="payslip-container">
  <h2>Teacher Payslip Report</h2>

  <div class="details">
    <p><span>Teacher ID:</span> <?= htmlspecialchars($teacher_id) ?></p>
    <p><span>Name:</span> <?= htmlspecialchars($teacher_name) ?></p>
    <p><span>Payroll Period:</span> <?= htmlspecialchars($from_date) ?> - <?= htmlspecialchars($to_date) ?></p>
    <p><span>Payroll Type:</span> <?= htmlspecialchars($payroll_type) ?></p>
  </div>

  <table class="grade-salary">
    <thead>
      <tr>
        <th>Grade</th>
        <th>Remaining Payment Last Month</th>
        <th>Fee Paid This Month</th>
        <th>Fee Unpaid This Month</th> <!-- Added column for unpaid fee -->
      </tr>
    </thead>
    <tbody>
      <?php foreach ($payroll_rows as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['grade']) ?></td>
        <td>Rs. <?= number_format($row['fee_per_student'] * $row['last_month_fee']) ?></td>
        <td>Rs. <?= number_format($row['fee_per_student'] * $row['paid_students']) ?></td>
        <td>Rs. <?= number_format($row['fee_per_student'] * $row['unpaid_students']) ?></td> <!-- Unpaid fee calculation -->
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="details">
    <p><span>Total Remaining Payment:</span> Rs. <?= number_format($total_last_month_fee) ?></p>
    <p><span>Total Fee Paid:</span> Rs. <?= number_format($total_paid_fee) ?></p>
    <p><span>Total Fee Unpaid:</span> Rs. <?= number_format($total_unpaid_fee) ?></p> <!-- Total unpaid fee -->
    <p><span>Deduction (20%):</span> Rs. <?= number_format($deduction) ?></p>
  </div>

  <p class="net-pay">Net Salary After Deduction: Rs. <?= number_format($net_salary) ?></p>

  <div class="button-container">
    <button class="close-btn" onclick="window.print();">
        <i class="fa-solid fa-print"></i> Print
    </button>
    <button class="close-btn" style="background-color: #ccc; color: #003366; margin-left: 15px;"
            onclick="window.location.href='reports.php';">
        Cancel
    </button>
</div>

</div>

</body>
</html>
