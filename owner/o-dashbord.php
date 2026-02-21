<?php include 'C:/xampp/htdocs/IMS/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Owner Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
            
        }
        body {
            display: flex;
            background: #f4f7fa;
            color: #333;
        }
        .sidebar {
            width: 300px;
            background: #003366;
            height: 180vh;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
        }
        .sidebar h1 {
            font-size: 36px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 30px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            color: #fff;
            font-size: 26px;
            font-weight: 500;
            padding: 12px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 8px;
            transition: background 0.3s, color 0.3s;
        }
        .nav-link:hover {
            background: #99ccff;
            color: #003366;
        }
        .nav-link.active {
            background: #99ccff;
            color: #003366;
        }
        .sidebar h1 span {
            font-size: 24px;
        }
        .content {
            flex: 1;
            padding: 50px;
            overflow: hidden;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .header h2 {
            color: #003366;
            font-size: 36px;
            font-weight: 600;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        .card {
            background: #ffffff;
            padding: 32px;
            text-align: center;
            border-radius: 12px;
            border-left: 5px solid #003366;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
            transition: transform 0.2s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }
        .card i {
            font-size: 36px;
            margin-bottom: 15px;
            color: #003366;
        }
        .card h3 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #003366;
            
        }
        .card span {
            font-size: 36px;
            font-weight: 700;
            color: #0066cc;
        }
        @media screen and (max-width: 768px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>📚 Naithalama <span>Higher Education center</span></h1>
        <a href="o-dashbord.php" class="nav-link active">📊 <span style="margin-left: 8px;"> Dashboard</span></a>
        <div>
            <a href="#" class="nav-link">👨‍🏫 <span style="margin-left: 8px;">Student Section</span></a>
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                <a href="student-reg.php" class="nav-link" style="font-size: 20px">➕  <span style="margin-left: 8px;"> Add Student</span></a>
                <a href="viewstudent.php" class="nav-link" style="font-size: 20px">👁 <span style="margin-left: 8px;"> View Student</span></a>
            </div>
        </div>
        <div>
            <a href="#" class="nav-link">👩‍🏫 <span style="margin-left: 8px;">Teacher Section</span></a>
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                <a href="teacherreg.php" class="nav-link" style="font-size: 20px">➕  <span style="margin-left: 8px;"> Add Teacher</span></a>
                <a href="teacherview.php" class="nav-link" style="font-size: 20px">👁 <span style="margin-left: 8px;"> View Teacher</span></a>
            </div>
        </div>
         <div>
            <a href="reports.php" class="nav-link">📑 <span style="margin-left: 8px;">Reports</span></a>
        </div>
        <div>
            <a href="settings.php" class="nav-link">⚙ <span style="margin-left: 8px;">Settings</span></a>
        </div>
        <a href="logout.php" class="nav-link" style="color: #dc2626;">🚪 <span style="margin-left: 8px;">Logout</span></a>
    </div>

    <div class="content">
        <div class="header">
            <h2>Owner</h2>
        </div>
        <div class="cards">
            <div class="card">
                <i class="fas fa-users"></i>
                <h3>Total Students</h3>
                <span>
                    <?php
                        $r = $conn->query("SELECT COUNT(*) AS total FROM students");
                        echo $r->fetch_assoc()['total'];
                    ?>
                </span>
            </div>

            <div class="card">
                <i class="fas fa-user-tie"></i>
                <h3>Total Teachers</h3>
                <span>
                    <?php
                        $r = $conn->query("SELECT COUNT(*) AS total FROM teachers");
                        echo $r->fetch_assoc()['total'];
                    ?>
                </span>
            </div>


            <div class="card">
    <i class="fas fa-dollar-sign"></i>
    <h3>Income</h3>
    <span>
        <?php
            $totalClass = $conn->query("SELECT SUM(total_fee) AS total FROM classfee");
            $totalReg   = $conn->query("SELECT SUM(total_fee) AS total FROM regfee_payment");

            $classFee = $totalClass->fetch_assoc()['total'] ?? 0;
            $regFee   = $totalReg->fetch_assoc()['total'] ?? 0;

            $totalIncome = $classFee + $regFee;

            echo "Rs. " . number_format($totalIncome, 2);
        ?>
    </span>
</div>


            <div class="card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>Payments</h3>
                <span>
                    <?php
                        $r = $conn->query("SELECT SUM(total_fee) AS total FROM payroll");
                        echo "Rs. " . number_format($r->fetch_assoc()['total']);
                    ?>
                </span>
            </div>

            <div class="card">
                <a href="classlist.php" style="text-decoration: none;">
                <i class="fas fa-book"></i>
                <h3>Class List</h3>
                </a>
               
            </div>

            <div class="card">
                <a href="viewtimetable.php" style="text-decoration: none;">
                <i class="fas fa-book"></i>
                <h3>Time Table</h3>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
