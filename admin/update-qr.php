<?php
session_start();
// Include the database connection
require '../db.php';

if (isset($_POST['search'])) {
    $searchId = $conn->real_escape_string($_POST['search-id']);
    $result = $conn->query("SELECT * FROM students WHERE id = '$searchId'");
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        $student_id = $student['id'];
        $student_name = $student['first_name'] . ' ' . $student['last_name'];
        $grade = $student['grade'];
        $student_found = true;

        $subjectResult = $conn->query("SELECT ss.subject_name 
                                       FROM studentsubject ss 
                                       WHERE ss.student_id = '$student_id'");
        if ($subjectResult->num_rows > 0) {
            while ($row = $subjectResult->fetch_assoc()) {
                $subjects[] = $row['subject_name'];
            }
        }
    } else {
        echo "<script>alert('Student ID not found.');</script>";
    }
}

$save_message = "";


    if (isset($_POST['save_qr'])) {
        $student_id = $_POST['student_id'];
        $student_name = $_POST['student_name'];
        $grade = $_POST['grade'];
        $subjects = isset($_POST['subjects']) ? $_POST['subjects'] : [];
        $month = $_POST['month'];
        $paid_status = $_POST['paid_status'];
    
        // Insert into update_qr (without paid_status)
        $stmt = $conn->prepare("INSERT INTO update_qr (student_id, student_name, grade) VALUES (?, ?, ?) ");
        $stmt->bind_param("sss", $student_id, $student_name, $grade);
    
        if ($stmt->execute()) {
            // Insert selected subjects into qr_subject (without month)
            foreach ($subjects as $subject) {
                $subject_stmt = $conn->prepare("INSERT INTO qr_subject (student_id, subject_name, paid_status, month) VALUES (?, ?, ?, ?) ");
                $subject_stmt->bind_param("ssss", $student_id, $subject, $paid_status, $month);
                $subject_stmt->execute();
            }
    
            echo "<script> window.location='update-qr.php';</script>";
        } else {
            echo "<script>alert('Failed to update.');</script>";
        }
    }
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student Payment Status</title>

    <style>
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
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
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

        input:focus,
        select:focus {
            border-color: #0066cc;
            background-color: #fff;
            outline: none;
        }

        .subject-checkbox {
            display: inline-block;
            margin-right: 15px;
            font-size: 20px;
            color: #003366;
        }

        .subject-checkbox input {
            margin-right: 5px;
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
        <h2>Student QR Code Generator</h2>
        <?php if ($save_message): ?>
            <p style="color: green;"><strong><?php echo $save_message; ?></strong></p>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="search-id">Search Student ID</label>
                <input type="text" name="search-id" id="search-id" placeholder="Enter Student ID" required />
            </div>
            <button type="submit" name="search">Search Student</button>
        </form>

        <?php if (!empty($student_id) ): ?>
  
    <form method="post" id="qr-form">
        <!-- Hidden fields to submit data -->
        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
        <input type="hidden" name="student_name" value="<?php echo $student_name; ?>">
        <input type="hidden" name="grade" value="<?php echo $grade; ?>">

        <div style="margin-top: 20px;">
            <p><strong>Student ID:</strong> <?php echo $student_id; ?></p>
            <p><strong>Student Name:</strong> <?php echo $student_name; ?></p>
            <p><strong>Grade:</strong> <?php echo $grade; ?></p>
            <p><strong>Subjects:</strong>
                <?php echo !empty($subjects) ? implode(', ', $subjects) : 'No subjects found for this student.'; ?>
            </p>
        </div>

        <div class="form-group">
            <label for="student-id">Student ID</label>
            <input type="text" id="student_id" value="<?php echo $student_id; ?>" readonly />
        </div>
        <div class="form-group">
            <label for="student-name">Student Name</label>
            <input type="text" id="student_name" value="<?php echo $student_name; ?>" readonly />
        </div>
        <div class="form-group">
            <label for="student-Grade">Grade</label>
            <input type="text" id="grade" value="<?php echo $grade; ?>" readonly />
        </div>
        <div class="form-group">
    <label>Select Subjects</label>
    <?php foreach ($subjects as $subject): ?>
        <div class="subject-checkbox">
            <input type="checkbox" name="subjects[]" value="<?php echo $subject; ?>" class="subject-checkbox-input" checked>
            <?php echo $subject; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="form-group">
    <label for="month">Month:</label>
    <select name="month" required>
        <?php
        $months = ["January", "February", "March", "April", "May", "June",
                   "July", "August", "September", "October", "November", "December"];
        foreach ($months as $m) {
            echo "<option value='$m'" . (isset($month) && $month == $m ? ' selected' : '') . ">$m</option>";
        }
        ?>
    </select>
</div>

<div class="form-group">
    <label for="paid_status">Paid Status:</label>
    <select name="paid_status" required>
        <option value="Paid" <?php echo (isset($paid_status) && $paid_status == 'Paid' ? 'selected' : ''); ?>>Paid</option>
        <option value="Unpaid" <?php echo (isset($paid_status) && $paid_status == 'Unpaid' ? 'selected' : ''); ?>>Unpaid</option>
    </select>
</div>

<button type="submit" name="save_qr">Update</button>
<button type="button" onclick="window.location.href='update-qr.php'">Clear</button>

    
    </div>
    
    </form>
    <?php endif; ?>



    </div>
    </div>
</body>
</html>
