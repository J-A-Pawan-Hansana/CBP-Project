<?php
include('../db.php');

// Queries to fetch sums and counts
$registrationPaidQuery = "
    SELECT COUNT(*) AS count, SUM(total_fee) AS amount
    FROM regfee_payment
    
";
$registrationUnpaidQuery = "
    SELECT COUNT(*) AS count, SUM(balance_due) AS amount
    FROM regfee_payment
   
";
$classPaidQuery = "
    SELECT COUNT(*) AS count, SUM(total_fee) AS amount
    FROM classfee
   
";
$classUnpaidQuery = "
    SELECT COUNT(*) AS count, SUM(balance_due) AS amount
    FROM classfee
    
";

// Execute queries
$registrationPaidResult = $conn->query($registrationPaidQuery)->fetch_assoc();
$registrationUnpaidResult = $conn->query($registrationUnpaidQuery)->fetch_assoc();
$classPaidResult = $conn->query($classPaidQuery)->fetch_assoc();
$classUnpaidResult = $conn->query($classUnpaidQuery)->fetch_assoc();

$registrationPaidCount = $registrationPaidResult['count'] ?? 0;
$registrationPaidAmount = $registrationPaidResult['amount'] ?? 0;

$registrationUnpaidCount = $registrationUnpaidResult['count'] ?? 0;
$registrationUnpaidAmount = $registrationUnpaidResult['amount'] ?? 0;

$classPaidCount = $classPaidResult['count'] ?? 0;
$classPaidAmount = $classPaidResult['amount'] ?? 0;

$classUnpaidCount = $classUnpaidResult['count'] ?? 0;
$classUnpaidAmount = $classUnpaidResult['amount'] ?? 0;


// Get Total Income and Due Income (student fees)
$studentIncomeResult = mysqli_query($conn, "SELECT  SUM(total_fee) AS total_paid FROM classfee");
$studentData = mysqli_fetch_assoc($studentIncomeResult);
$totalIncome = $studentData['total_paid'] ?? 0;
$paidIncome = $studentData['total_paid'] ?? 0;
$dueIncome = $totalIncome - $paidIncome;

// Get Total Payments and Due Payments (teacher salary or employee salary)
$salaryResult = mysqli_query($conn, "SELECT SUM(total_fee) AS total_salary FROM payroll");
$salaryData = mysqli_fetch_assoc($salaryResult);
$totalPayments = $salaryData['total_salary'] ?? 0;
$paidPayments = $salaryData['total_salary'] ?? 0;
$duePayments = $totalPayments - $paidPayments;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Payment Manager Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Roboto',sans-serif; }
    body { display:flex; background:#f4f7fa; color:#333; }
    .sidebar { width:300px; background:#003366; height:180vh; padding:20px; box-shadow:2px 0 6px rgba(0,0,0,0.1); }
    .sidebar h1 { font-size:36px; font-weight:600; color:#fff; margin-bottom:30px; }
    .nav-link { display:flex; align-items:center; color:#fff; font-size:26px; font-weight:500;
                padding:12px; border-radius:6px; text-decoration:none; margin-bottom:8px;
                transition:background 0.3s,color 0.3s; }
    .nav-link:hover, .nav-link.active { background:#99ccff; color:#003366; }
    .sidebar h1 span { font-size:22px; }
    .content { flex:1; padding:50px; overflow:hidden; }
    .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
    .header h2 { color:#003366; font-size:32px; font-weight:600; }
    .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:24px; }
    .card { background:#fff; padding:32px; text-align:center; border-radius:12px;
             border-left:5px solid #003366; box-shadow:0 4px 8px rgba(0,0,0,0.12);
             transition:transform 0.2s,box-shadow 0.3s; }
    .card:hover { transform:translateY(-6px); box-shadow:0 8px 16px rgba(0,0,0,0.15); }
    .card i { font-size:35px; margin-bottom:15px; color:#003366; }
    .card h3 { font-size:26px; font-weight:600; margin-bottom:12px; color:#003366; }
    .card span { font-size:32px; font-weight:600; color:#0066cc; display:block; }
    .card small { color:#666; font-size:20px; display:block; margin-top:8px; }
    @media screen and (max-width:768px) { .cards { grid-template-columns:1fr; } }
  </style>
</head>
<body>
  <div class="sidebar">
    <h1>📚 Naithalama <span>Higher Education Center</span></h1>
    <a href="p-dashbord.php" class="nav-link active">📊 <span style="margin-left:8px;">Dashboard</span></a>
    <div>
      <a href="#" class="nav-link">💸 <span style="margin-left:8px;">Registration Fee</span></a>
      <div style="margin-left:15px;display:flex;flex-direction:column;gap:8px;margin-top:8px;">
        <a href="add-regfee.php" class="nav-link" style="font-size:20px">➕ <span style="margin-left:8px;">Add Payment</span></a>
        <a href="view-regfee.php" class="nav-link" style="font-size:20px">👁 <span style="margin-left:8px;">View Payment</span></a>
      </div>
    </div>
    <div>
      <a href="#" class="nav-link">💰 <span style="margin-left:8px;">Class Fee</span></a>
      <div style="margin-left:15px;display:flex;flex-direction:column;gap:8px;margin-top:8px;">
        <a href="add-classfee.php" class="nav-link" style="font-size:20px">➕ <span style="margin-left:8px;">Add Payment</span></a>
        <a href="view-classfee.php" class="nav-link" style="font-size:20px">👁 <span style="margin-left:8px;">View Payment</span></a>
      </div>
    </div>

    <div>
            <a href="#" class="nav-link">👨‍🏫 <span style="margin-left: 8px;">Teacher</span></a>
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                <a href="generate-teacherpayment.php" class="nav-link" style="font-size: 20px">💵 <span style="margin-left: 8px;">Generate Payment Bill</span></a>
                <a href="view-teacherpayrol.php" class="nav-link" style="font-size: 20px">📑 <span style="margin-left: 8px;">Payment List</span></a>
            </div>
        </div>

      

        <div>
            <a href="reports.php" class="nav-link">📑 <span style="margin-left: 8px;">Reports</span></a>
        </div>
    
    <div><a href="settings.php" class="nav-link">⚙ <span style="margin-left:8px;">Settings</span></a></div>
    <a href="logout.php" class="nav-link" style="color:#dc2626;">🚪 <span style="margin-left:8px;">Logout</span></a>
  </div>

  <div class="content">
    <div class="header">
      <h2>Payment Manager</h2>
    </div>
    <div class="cards">
      <div class="card">
        <i class="fas fa-dollar-sign"></i>
        <h3>Paid Registration Fee</h3>
        <span>Rs. <?php echo number_format($registrationPaidAmount, 2); ?></span>
        <small><?php echo $registrationPaidCount; ?> payments</small>
      </div>
     
      <div class="card">
        <i class="fas fa-money-bill-wave"></i>
        <h3>Paid Class Fee</h3>
        <span>Rs. <?php echo number_format($classPaidAmount, 2); ?></span>
        <small><?php echo $classPaidCount; ?> payments</small>
      </div>

      
            
            <div class="card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>Total Payments</h3>
                <span>Rs. <?php echo number_format($paidPayments); ?></span>
            </div>
     
    </div>
  </div>
</body>
</html>
