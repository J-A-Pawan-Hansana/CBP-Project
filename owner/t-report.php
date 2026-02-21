<?php
require_once '../db.php';

$month = isset($_GET['month']) ? $_GET['month'] : '';

if (!$month) {
    die("Please provide the month parameter.");
}

$query = $conn->prepare("
    SELECT teacher_id, subject, grade, total_fee 
    FROM payroll 
    WHERE DATE_FORMAT(created_at, '%Y-%m') = ?
");
$query->bind_param("s", $month);
$query->execute();
$result = $query->get_result();

$records = [];
$totalAmount = 0;
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
    $totalAmount += $row['total_fee'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Teacher Payment Report</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
        margin: 0; padding: 0; box-sizing: border-box;
        font-family: 'Roboto', sans-serif;
        font-size: 28px;
    }
    body {
        background: #f4f7fa;
        padding: 20px;
        color: #333;
    }
    .report-container {
        max-width: 900px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border: 3px solid #003366;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        
    }
    h2 {
        text-align: center;
        color: #003366;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #003366;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #003366;
        color: white;
    }
    .total {
        text-align: right;
        font-weight: bold;
        font-size: 28px;
        margin-top: 20px;
        color: #003366;
    }
    .button-container {
        margin-top: 30px;
        text-align: center;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        background-color: #003366;
        color: #fff;
        font-size: 20px;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn.cancel {
        background-color: #ccc;
        color: #003366;
        margin-left: 10px;
    }
  </style>
</head>
<body>

<div class="report-container">
    <h2>Teacher Payment Report – <?=htmlspecialchars($month)?></h2>

    <?php if (empty($records)): ?>
        <p style="text-align:center; font-size:28px;">No payments found for this month.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Teacher ID</th>
                    <th>Subject</th>
                    <th>Grade</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                <tr>
                    <td><?=htmlspecialchars($row['teacher_id'])?></td>
                    <td><?=htmlspecialchars($row['subject'])?></td>
                    <td><?=htmlspecialchars($row['grade'])?></td>
                    <td>Rs. <?=number_format($row['total_fee'], 2)?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="total">Total Amount Paid: Rs. <?=number_format($totalAmount, 2)?></p>
    <?php endif; ?>

    <div class="button-container">
        <button class="btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
        <button class="btn cancel" onclick="window.location.href='reports.php'">Cancel</button>
    </div>
</div>

</body>
</html>
