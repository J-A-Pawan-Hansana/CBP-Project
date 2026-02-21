<?php
session_start();
// Include the database connection
require '../db.php';

$student = null;
$subjects = [];
$error = '';
$success = '';
$subject_list = [];

// Fetch all unique subject names for dropdown
$subject_query = "SELECT DISTINCT subject_name FROM qr_subject ORDER BY subject_name ASC";
$subject_result = mysqli_query($conn, $subject_query);
while ($row = mysqli_fetch_assoc($subject_result)) {
    $subject_list[] = $row['subject_name'];
}

// Initialize studentIdValue for input value attribute
$studentIdValue = '';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_attendance'])) {
        // Handle attendance form
        $student_id = $_POST['student_id'];
        $grade = $_POST['grade'];
        $subject_name = $_POST['subject_name'];
        $status = $_POST['status'];
        $attendance_date = date('Y-m-d');

        $insert = "INSERT INTO attendance (grade, subjects, student_id, attendance_date, status)
                   VALUES ('$grade', '$subject_name', '$student_id', '$attendance_date', '$status')";

        if (mysqli_query($conn, $insert)) {
            $success = "Attendance marked successfully.";
        } else {
            $error = "Failed to mark attendance.";
        }
    } else {
        // Handle student search form
        $student_id = trim($_POST['student_id']);
        $month = trim($_POST['month']);
        $subject_filter = trim($_POST['subject_name']);

        if ($student_id && $month && $subject_filter) {
            $sql = "SELECT * FROM update_qr WHERE student_id = '$student_id'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $student = mysqli_fetch_assoc($result);

                $subject_sql = "SELECT subject_name, paid_status, month FROM qr_subject 
                                WHERE student_id = '$student_id' 
                                AND month = '$month' 
                                AND subject_name = '$subject_filter'";

                $subject_result = mysqli_query($conn, $subject_sql);
                while ($row = mysqli_fetch_assoc($subject_result)) {
                    $subjects[] = $row;
                }
            } else {
                $error = "No student data found for the given ID.";
            }
        } else {
            $error = "Please enter Student ID, select Month, and Subject.";
        }
    }
    // After POST, keep student_id in the input
    $studentIdValue = isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Student From QR</title>
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 20px;
        background-color: #f9f9f9;
        color: #333;
    }

    h2, h3, h4 {
        color: #2c3e50;
    }

    form {
        background: #fff;
        padding: 20px;
        margin-bottom: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 14px;
    }

    input[type="text"],
    select {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fafafa;
        transition: border 0.3s ease;
    }

    input[type="text"]:focus,
    select:focus {
        border-color: #3498db;
        outline: none;
        background-color: #fff;
    }

    button {
        background-color: #3498db;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 15px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #2980b9;
    }

    .student-info {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .student-info p {
        margin: 10px 0;
        font-size: 15px;
    }

    ul {
        padding-left: 20px;
        list-style-type: disc;
    }

    li {
        font-size: 15px;
        margin-bottom: 5px;
    }

    .success {
        color: green;
        margin-bottom: 15px;
    }

    .error {
        color: red;
        margin-bottom: 15px;
    }

    .alert-box {
        padding: 15px 20px;
        margin: 15px 0;
        border-radius: 6px;
        position: relative;
        font-size: 15px;
        box-shadow: 0 1px 5px rgba(0,0,0,0.1);
    }

    .alert-box.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-box .close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        background: transparent;
        border: none;
        font-size: 20px;
        color: #155724;
        cursor: pointer;
        font-weight: bold;
    }

    @media (max-width: 600px) {
        body {
            padding: 15px;
        }

        form, .student-info {
            padding: 15px;
        }

        input[type="text"],
        select,
        button {
            font-size: 16px;
        }

        button {
            width: 100%;
        }

        h2, h3, h4 {
            font-size: 20px;
        }
    }
    </style>
</head>
<body>

<h2>Search Student Payment Info</h2>
<form method="post">
    <div class="form-group">
        <label for="student_id">Enter Student ID:</label>
        <input type="text" name="student_id" id="student_id" required value="<?php echo $studentIdValue; ?>" />
    </div>

    <div class="form-group">
        <label for="month">Select Month:</label>
        <select name="month" id="month" required>
            <option value="">-- Select Month --</option>
            <?php
            $months = ["January", "February", "March", "April", "May", "June",
                       "July", "August", "September", "October", "November", "December"];
            foreach ($months as $m) {
                $selected = (isset($_POST['month']) && $_POST['month'] == $m) ? 'selected' : '';
                echo "<option value='$m' $selected>$m</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="subject_name">Select Subject:</label>
        <select name="subject_name" id="subject_name" required>
            <option value="">-- Select Subject --</option>
            <?php
            foreach ($subject_list as $subj) {
                $selected = (isset($_POST['subject_name']) && $_POST['subject_name'] == $subj) ? 'selected' : '';
                echo "<option value='$subj' $selected>$subj</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit">Search</button>
</form>

<?php if ($error): ?>
    <p style="color: red;"><strong><?php echo $error; ?></strong></p>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert-box success" id="successBox">
        <?php echo htmlspecialchars($success); ?>
        <button class="close-btn" onclick="closeAndReload()">×</button>
    </div>
<?php endif; ?>

<?php if ($student): ?>
    <div class="student-info">
        <h3>Student Info</h3>
        <p><strong>ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($student['student_name']); ?></p>
        <p><strong>Grade:</strong> <?php echo htmlspecialchars($student['grade']); ?></p>
        <p><strong>Month:</strong> <?php echo htmlspecialchars($month); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($subject_filter); ?></p>

        <?php if (!empty($subjects)): ?>
            <h4>Payment Status</h4>
            <ul>
                <?php foreach ($subjects as $sub): ?>
                    <li><strong><?php echo htmlspecialchars($sub['subject_name']); ?></strong> - <?php echo htmlspecialchars($sub['paid_status']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No payment data found for this subject in the selected month.</p>
        <?php endif; ?>

        <h4>Mark Attendance</h4>
        <form method="post">
            <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student['student_id']); ?>">
            <input type="hidden" name="grade" value="<?php echo htmlspecialchars($student['grade']); ?>">
            <input type="hidden" name="subject_name" value="<?php echo htmlspecialchars($subject_filter); ?>">
            <div class="form-group">
                <label for="status">Attendance Status:</label>
                <select name="status" id="status" required>
                    <option value="">-- Select Status --</option>
                    <option value="Present">Present</option>
                </select>
            </div>
            <button type="submit" name="mark_attendance">Mark Attendance</button>
        </form>
    </div>
<?php endif; ?>

<script>
function closeAndReload() {
    document.getElementById('successBox').style.display = 'none';
    setTimeout(() => {
        window.location.href = 'view_qr.php'; // Adjust if your file name is different
    }, 200);
}

// Auto-fill Student ID input from URL query ?student_id=... only if input is empty
window.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('student_id');
    if (input && input.value.trim() === '') {
        const urlParams = new URLSearchParams(window.location.search);
        const studentIdFromUrl = urlParams.get('student_id');
        if (studentIdFromUrl) {
            input.value = studentIdFromUrl;
        }
    }
});
</script>

</body>
</html>
