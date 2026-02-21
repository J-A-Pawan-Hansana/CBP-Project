<?php
session_start();
// Include the database connection
require '../db.php';

// Count total QR codes
$totalQR = 0;
$qrResult = $conn->query("SELECT COUNT(*) AS total FROM student_qr");
if ($qrResult && $row = $qrResult->fetch_assoc()) {
    $totalQR = $row['total'];
}


?>

<!DOCTYPE html> 
<html lang="en"> 
<head>     
    <meta charset="UTF-8" />     
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>     
    <title>Admin Dashboard</title>     
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />     
    <style>
        /* [Your Original CSS Remains Unchanged] */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
            font-size: 24px;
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
            font-size: 26px;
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
            font-size: 32px;
            font-weight: 600;
        }
        .topic h2 {
            color: #003366;
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 20px;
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
            font-size: 35px;
            margin-bottom: 15px;
            color: #003366;
        }
        .card h3 {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #003366;
        }
        .card span {
            font-size: 32px;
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
        <h1>📚 Naithalama <span style="font-size: 22px;">Higher Education Center</span></h1>         
        <a href="admin.php" class="nav-link active">📊 <span style="margin-left: 8px;">Dashboard</span></a>                  
        <div>             
            <a href="#" class="nav-link">📌 <span style="margin-left: 8px;">QR</span></a>             
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">                 
                <a href="qr-generater.php" class="nav-link" style="font-size: 20px">🔄 <span style="margin-left: 8px;">Generate QR</span></a>                 
                <a href="update-qr.php" class="nav-link" style="font-size: 20px">➕ <span style="margin-left: 8px;">Update QR</span></a>             
            </div>         
        </div> 
        <div>
    <a href="attendance.php" class="nav-link">📝 <span style="margin-left: 8px;">Attendance</span></a>
</div>
        
        <div>             
            <a href="timetable.php" class="nav-link">📅 <span style="margin-left: 8px;">Time Table</span></a>         
        </div>                  
        <div>             
            <a href="classlist.php" class="nav-link">🏫 <span style="margin-left: 8px;">Class List</span></a>         
        </div>                  
        <div>             
            <a href="update-webpage.php" class="nav-link">📚 <span style="margin-left: 8px;">Web Page Maintain</span></a>         
        </div> 
        <div>
    <a href="classfee-update.php" class="nav-link">💰 <span style="margin-left: 8px;">Update Class Fee</span></a>
</div>
        
        <div>             
            <a href="report.php" class="nav-link">📑 <span style="margin-left: 8px;">Reports</span></a>         
        </div>         
        <div>             
            <a href="#" class="nav-link">👥 <span style="margin-left: 8px;">Users</span></a>             
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">                 
                <a href="add-users.php" class="nav-link" style="font-size: 20px">🔄 <span style="margin-left: 8px;">Add User</span></a>                 
                <a href="view_users.php" class="nav-link" style="font-size: 20px">👁 <span style="margin-left: 8px;">View User</span></a>             
            </div>         
        </div>         
        <div>             
            <a href="settings.php" class="nav-link">⚙ <span style="margin-left: 8px;">Settings</span></a>         
        </div>                  
        <a href="logout.php" class="nav-link" style="color: #dc2626;">🚪 <span style="margin-left: 8px;">Logout</span></a>     
    </div>      

    <div class="content">         
        <div class="header">             
            <h2>Admin</h2>         
        </div>          

        <div>             
            <div class="topic">                 
                <h2>Due Tasks Details</h2>             
            </div>          
            <div class="cards">                 
                <div class="card">                     
                    <i class="fas fa-qrcode"></i>                     
                    <h3>QR Generate</h3>                     
                    <span><?php echo $totalQR; ?> QRs</span>                 
                </div>                 
                        
            </div>         
        </div>     
    </div> 
</body> 
</html>
