<?php
include '../db.php'; // adjust path if needed

// Fetch distinct grades
$gradesResult = mysqli_query($conn, "SELECT DISTINCT grade FROM attendance ORDER BY grade ASC");

// Fetch distinct subjects
$subjectsResult = mysqli_query($conn, "SELECT DISTINCT subjects FROM attendance ORDER BY subjects ASC");

// Year dropdown options (customize as needed)
$currentYear = date('Y');
$years = [];
for ($i = $currentYear - 2; $i <= $currentYear + 2; $i++) {
    $years[] = $i;
}

// Month list (constant Jan–Dec)
$months = [
    '01' => 'January',
    '02' => 'February',
    '03' => 'March',
    '04' => 'April',
    '05' => 'May',
    '06' => 'June',
    '07' => 'July',
    '08' => 'August',
    '09' => 'September',
    '10' => 'October',
    '11' => 'November',
    '12' => 'December',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>School Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
       <style>
        /* Your existing CSS styling */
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
            min-height: 100vh;
        }

        .sidebar {
            width: 300px;
            background: #003366;
            height: 180vh;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
            position: absolute;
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

       

        .sidebar h1 span {
            font-size: 26px;
        }

      

        .main-content {
            margin-left: 300px;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
          
            width: 100%;
            max-width: 600px;
            text-align: center;
        }


        h2 {
            color: #003366;
            margin-bottom: 25px;
            font-size: 32px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            width: 100%;
        }

        label {
            font-size: 24px;
            color: #003366;
            margin-bottom: 8px;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            font-size: 20px;
            border: 2px solid #003366;
            border-radius: 6px;
            margin-top: 8px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

        button {
            background: #003366;
            color: white;
            padding: 12px 25px;
            font-size: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 25px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }

    </style>
</head>
<body>

<div class="sidebar">
        <h1>📚 Naithalama <br> <span style="font-size: 22px;">Higher Education Center</span></h1>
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


    <div class="main-content">
    <div class="container">
<!-- Form for selecting grade and subject -->
<form action="attendance-report.php" method="get" target="_blank" class="container">
    <h2>Generate Attendance Report</h2>

    <!-- Grade Dropdown -->
        <div class="form-group">
            <label for="grade">Select Grade:</label>
            <select name="grade" id="grade" required>
                <option value="">-- Select Grade --</option>
                <?php while ($row = mysqli_fetch_assoc($gradesResult)) { ?>
                    <option value="<?php echo htmlspecialchars($row['grade']); ?>">
                        <?php echo htmlspecialchars($row['grade']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Subject Dropdown -->
        <div class="form-group">
            <label for="subject">Select Subject:</label>
            <select name="subject" id="subject" required>
                <option value="">-- Select Subject --</option>
                <?php while ($row = mysqli_fetch_assoc($subjectsResult)) { ?>
                    <option value="<?php echo htmlspecialchars($row['subjects']); ?>">
                        <?php echo htmlspecialchars($row['subjects']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Year Dropdown -->
        <div class="form-group">
            <label for="year">Select Year:</label>
            <select name="year" id="year" required>
                <option value="">-- Select Year --</option>
                <?php foreach ($years as $year) { ?>
                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                <?php } ?>
            </select>
        </div>

        <!-- Month Dropdown -->
        <div class="form-group">
            <label for="month">Select Month:</label>
            <select name="month" id="month" required>
                <option value="">-- Select Month --</option>
                <?php foreach ($months as $key => $name) { ?>
                    <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                <?php } ?>
            </select>
        </div>



    <div class="form-group">
        <button type="submit">Generate Report</button>
    </div>
</form>

</div>
</div>
</body>
</html>
