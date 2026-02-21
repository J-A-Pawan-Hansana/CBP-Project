<?php
require_once '../db.php';

if (isset($_GET['teacher_id']) && isset($_GET['subject']) && isset($_GET['grade'])) {
    $teacher_id = $_GET['teacher_id'];
    $subject = $_GET['subject'];
    $grade = $_GET['grade'];

    // Get payroll data for the teacher, subject, and grade
    $sql = "SELECT * FROM payroll WHERE teacher_id='$teacher_id' AND subject='$subject' AND grade='$grade'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Fetching payroll details
        $payroll_type = $row['payroll_type'];
        $from_date = $row['from_date'];
        $to_date = $row['to_date'];
        $grade = $row['grade'];
        $subject = $row['subject'];
        $fee_per_student = $row['fee_per_student'];
        $paid_students = $row['paid_students'];
        $unpaid_students = $row['unpaid_students'];
        $last_month_fee = $row['last_month_fee'];
        $month = $row['month'];
        $created_at = $row['created_at'];
        $total_fee = $row['total_fee'];

        // Get teacher full name
        $teacher_sql = "SELECT first_name, last_name FROM teachers WHERE id='$teacher_id'";
        $teacher_result = $conn->query($teacher_sql);

        if ($teacher_result && $teacher_result->num_rows > 0) {
            $teacher_data = $teacher_result->fetch_assoc();
            $teacher_name = $teacher_data['first_name'] . ' ' . $teacher_data['last_name'];
        } else {
            $teacher_name = "Unknown";
        }

        // Calculating amounts
        $this_month_paid_amount = $fee_per_student * $paid_students;
        $this_month_unpaid_amount = $fee_per_student * $unpaid_students;
        $total_balance = ($last_month_fee * $fee_per_student) + $this_month_paid_amount;

    } else {
        echo "No payroll data found for the selected teacher, subject, and grade.";
        exit;
    }

} else {
    echo "Teacher ID, subject, or grade not provided.";
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Payslip</title>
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
            padding: 25px;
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
            font-size: 24px;
            margin: 5px 0;
        }

        .details span {
            font-weight: bold;
            color: #003366;
        }

        .allowances-deductions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .box {
            width: 48%;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #003366;
        }

        .box h4 {
            margin-bottom: 10px;
            color: #003366;
            text-transform: uppercase;
            text-align: center;
        }

        .box ul {
            list-style: none;
            font-size: 24px;
            padding: 0;
        }

        .box ul li {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 20px;
        }

        .net-pay {
            text-align: right;
            font-size: 24px;
            margin-top: 20px;
            font-weight: bold;
            color: #003366;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .print-btn {
            width: 200px;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            font-size: 20px;
            border-radius: 8px;
            cursor: pointer;
            text-transform: uppercase;
            font-weight: bold;
        }

        .print-btn:hover {
            background: #218838;
        }
        .close-btn {
    width: 200px;
    padding: 12px;
    background: #dc3545;
    color: white;
    border: none;
    font-size: 20px;
    border-radius: 8px;
    cursor: pointer;
    text-transform: uppercase;
    font-weight: bold;
    margin-left: 20px;
}

.close-btn:hover {
    background: #c82333;
}


        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="payslip-container">
        <h2>Teacher Payslip</h2>

        <div class="details">
            <p><span>Teacher ID:</span> <?php echo $teacher_id; ?></p>
            <p><span>Name:</span> <?php echo $teacher_name; ?></p>
            <p><span>Payroll Period:</span> <?php echo date('F j, Y', strtotime($from_date)) . ' - ' . date('F j, Y', strtotime($to_date)); ?></p>
            <p><span>Payroll Type:</span> <?php echo $payroll_type; ?></p>
            <p><span>Grade & Subject:</span> <?php echo $grade . ' - ' . $subject; ?></p>
            <p><span>Total Students:</span> <?php echo $paid_students + $unpaid_students; ?></p>
            <p><span>Paid Students:</span> <?php echo $paid_students; ?></p>
            <p><span>Unpaid Students:</span> <?php echo $unpaid_students; ?></p>
            <p><span>Fee Per Student:</span> Rs.<?php echo number_format($fee_per_student, 2); ?></p>
        </div>

        <div class="allowances-deductions">
            <div class="box">
                <h4>Last Month</h4>
                <ul>
                    <li><span>Unpaid Students</span> <span></span></li>
                    <li><span>Paid in this month</span><span>Rs.<?php echo number_format($last_month_fee * $fee_per_student, 2); ?></span></li>
                    <li><span>Available Balance</span> <span>Rs.<?php echo number_format($last_month_fee * $fee_per_student, 2); ?></span></li>
                </ul>
            </div>
            <div class="box">
                <h4>This Month</h4>
                <ul>
                    <li><span>Paid</span> <span>Rs.<?php echo number_format($this_month_paid_amount, 2); ?></span></li>
                    <li><span>Unpaid</span> <span>Rs.<?php echo number_format($this_month_unpaid_amount, 2); ?></span></li>
                    <li><span>Available Balance</span> <span>Rs.<?php echo number_format($this_month_paid_amount, 2); ?></span></li>
                </ul>
            </div>
        </div>

        <p class="net-pay">Total Balance: Rs.<?php echo number_format($total_balance, 2); ?></p>

        <div class="button-container">
    <button class="print-btn" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
    <button class="close-btn" onclick="window.location.href='reports.php';">Close</button>
</div>


    </div>
</body>
</html>
