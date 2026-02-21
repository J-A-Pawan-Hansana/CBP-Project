<?php
session_start();
// Include the database connection
require '../db.php';

$grade_filter = '';
$subject_filter = '';
$filter_date = '';
$attendance_data = [];
$subjects = [];

// Get distinct subjects for dropdown
$subject_query = "SELECT DISTINCT subjects FROM attendance ORDER BY subjects ASC";
$subject_result = mysqli_query($conn, $subject_query);
while ($row = mysqli_fetch_assoc($subject_result)) {
    $subjects[] = $row['subjects'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade_filter = isset($_POST['grade']) ? trim($_POST['grade']) : '';
    $subject_filter = isset($_POST['subject_name']) ? trim($_POST['subject_name']) : '';
    $filter_date = isset($_POST['attendance_date']) ? trim($_POST['attendance_date']) : '';
    $student_id_filter = isset($_POST['student_id']) ? $_POST['student_id'] : '';

    $query = "SELECT * FROM attendance WHERE 1=1";

    if (!empty($grade_filter)) {
        $query .= " AND grade = '$grade_filter'";
    }

    if (!empty($subject_filter)) {
        $query .= " AND subjects = '$subject_filter'";
    }

    if (!empty($filter_date)) {
        $query .= " AND attendance_date = '$filter_date'";
    }
    if ($student_id_filter) {
        $query .= " AND student_id = '$student_id_filter'";
    }

    $query .= " ORDER BY attendance_date DESC";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $attendance_data[] = $row;
        }
    }
}
$student_id_filter = isset($_POST['student_id']) ? $_POST['student_id'] : '';

?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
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
            background: #f9f9f9;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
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

        input:focus,
        select:focus {
            border-color: #0066cc;
            background-color: #fff;
            outline: none;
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
        
table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background:#003366;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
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
<h2>View Attendance</h2>
<form method="post">
    <div class="form-group">
        <label for="grade">Select Grade:</label>
        <select name="grade" id="grade">
            <option value="">-- All Grades --</option>
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="Grade <?php echo $i; ?>" <?php echo ($grade_filter == "Grade $i") ? 'selected' : ''; ?>>
                    Grade <?php echo $i; ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="subject_name">Select Subject:</label>
        <select name="subject_name" id="subject_name">
            <option value="">-- All Subjects --</option>
            <?php foreach ($subjects as $subject): ?>
                <option value="<?php echo htmlspecialchars($subject); ?>" <?php echo ($subject_filter == $subject) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($subject); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="attendance_date">Select Date:</label>
        <input type="date" name="attendance_date" id="attendance_date" value="<?php echo htmlspecialchars($filter_date); ?>">
    </div>

    <!-- Optional Search for student_id -->
   <div class="form-group">
    <label for="student_id">Student ID (optional):</label>
    <input type="text"
           name="student_id"
           id="student_id"
           value="<?php echo htmlspecialchars($student_id_filter); ?>"
           placeholder="Enter student ID"
           pattern="^[0-9]*$"
           title="Only numeric digits allowed">
</div>

   

    <button type="submit">Filter</button>
</form>


<?php if (!empty($attendance_data)): ?>
    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Grade</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attendance_data as $row): ?>
                <tr>
                    <td data-label="Student ID"><?php echo htmlspecialchars($row['student_id']); ?></td>
                    <td data-label="Grade"><?php echo htmlspecialchars($row['grade']); ?></td>
                    <td data-label="Subject"><?php echo htmlspecialchars($row['subjects']); ?></td>
                    <td data-label="Status"><?php echo htmlspecialchars($row['status']); ?></td>
                    <td data-label="Date"><?php echo htmlspecialchars($row['attendance_date']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <p><strong>No attendance records found.</strong></p>
<?php endif; ?>

</div>
</div>

</body>
</html>
