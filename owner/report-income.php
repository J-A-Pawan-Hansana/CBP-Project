<?php
require_once '../db.php';

$month = isset($_GET['month']) ? $_GET['month'] : '';

if (!$month) {
    die("Please provide the month parameter.");
}

// Registration Fees grouped by grade for the month
$regQ = $conn->prepare("
    SELECT 
        grade,
        SUM(total_fee) AS total_fee
    FROM regfee_payment
    WHERE DATE_FORMAT(paid_on, '%Y-%m') = ?
    GROUP BY grade
");
$regQ->bind_param("s", $month);
$regQ->execute();
$regR = $regQ->get_result();

$regData = [];
$totalRegAll = 0;
while ($row = $regR->fetch_assoc()) {
    $regData[$row['grade']] = $row['total_fee'];
    $totalRegAll += $row['total_fee'];
}

// Class Fees grouped by grade and subject for the month
$classQ = $conn->prepare("
    SELECT 
        cf.grade,
        s.subject_name,
        SUM(cf.total_fee) AS total_fee
    FROM classfee cf
    JOIN classfee_subjects s ON cf.id = s.classfee_id
    WHERE DATE_FORMAT(cf.paid_on, '%Y-%m') = ?
    GROUP BY cf.grade, s.subject_name
    ORDER BY cf.grade, s.subject_name
");
$classQ->bind_param("s", $month);
$classQ->execute();
$classR = $classQ->get_result();

$classData = [];
$totalClassAll = 0;
while ($row = $classR->fetch_assoc()) {
    $classData[] = $row; // flat array of all records
    $totalClassAll += $row['total_fee'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Income Report for <?=htmlspecialchars($month)?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
        margin: 0; padding: 0; box-sizing: border-box;
        font-family: 'Roboto', sans-serif;
        font-size: 28px;
    }
    body {
        background: #f4f7fa;
        color: #333;
        min-height: 100vh;
        padding: 20px;
    }
    .payslip-container {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        max-width: 900px;
        margin: 0 auto 40px auto;
        border: 3px solid #003366;
    }
    h2 {
        color: #003366;
        text-align: center;
        margin-bottom: 20px;
        font-size: 28px;
        text-transform: uppercase;
    }
    h3 {
        color: #003366;
        margin-top: 30px;
        margin-bottom: 10px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        padding: 10px;
        border: 1px solid #003366;
        text-align: left;
    }
    th {
        background-color: #003366;
        color: white;
    }
    .net-pay {
        text-align: right;
        font-size: 28px;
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

<h2>Income Report – <?=htmlspecialchars($month)?></h2>

<div class="payslip-container">
  <h3>Registration Fees by Grade</h3>
  <table>
    <thead>
      <tr>
        <th>Grade</th>
        <th>Total Amount (Rs.)</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($regData)): ?>
      <tr><td colspan="2" style="text-align:center;">No registration fee payments found.</td></tr>
      <?php else: ?>
        <?php foreach ($regData as $grade => $amount): ?>
        <tr>
          <td><?=htmlspecialchars($grade)?></td>
          <td><?=number_format($amount, 2)?></td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
  <p class="net-pay">Total Registration Fees: Rs. <?=number_format($totalRegAll, 2)?></p>


  <h3>Class Fees by Grade and Subject</h3>
  <table>
    <thead>
      <tr>
        <th>Grade</th>
        <th>Subject</th>
        <th>Total Amount (Rs.)</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($classData)): ?>
      <tr><td colspan="3" style="text-align:center;">No class fee payments found.</td></tr>
      <?php else: ?>
        <?php foreach ($classData as $row): ?>
        <tr>
          <td><?=htmlspecialchars($row['grade'])?></td>
          <td><?=htmlspecialchars($row['subject_name'])?></td>
          <td><?=number_format($row['total_fee'], 2)?></td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
  <p class="net-pay">Total Class Fees: Rs. <?=number_format($totalClassAll, 2)?></p>

<hr style="border: 1px solid black;">

  <p class="net-pay" style="font-size: 28px;">Grand Total: Rs. <?=number_format($totalRegAll + $totalClassAll, 2)?></p>
</div>

<div class="button-container">
  <button class="close-btn" onclick="window.print();">
    <i class="fa-solid fa-print"></i> Print
  </button>
  <button class="close-btn" style="background:#ccc; color:#003366; margin-left:15px;" onclick="window.location.href='reports.php';">
    Cancel
  </button>
</div>

</body>
</html>
