<?php include('../db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'roboto', sans-serif;
            font-size: 24px;
            
        }

        body {
            background: #f4f7fa;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 300px;
            background: #003366;
            height: 150vh;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
            position: absolute;
            top: 0;
            left: 0;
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

        .main-content {
            margin-left: 300px;
            padding: 40px;
            width: calc(100% - 300px);
            display: grid;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            width: 100%;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .form-header {
            font-size: 36px;
            font-weight: 600;
            color: #003366;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: 500;
            color: #003366;
        }

        .form-group input,
        .form-group select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #cae9f5;
            background: #cae9f5;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #003366;
            box-shadow: 0 0 0 2px rgba(0, 51, 102, 0.3);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn.cancel {
            background: #003366;
            color: white;
        }

        .btn.submit {
            background: #003366;
            color: white;
        }

        .btn.submit:hover,
        .btn.cancel:hover {
            background: #002244;
        }

        h2 {
            color: #003366;
            margin-bottom: 15px;
            text-align:left;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
            text-align: center;
        }

        .close-btn {
            color: #aaa;
            float: right;
            font-size: 32px;
            font-weight: bold;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .subjects label {
            display: inline-block;
            margin-right: 15px;
            font-size: 24px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h1>📚 Naithalama <br> <span style="font-size:22px;">Higher Education Center</span></h1>
    <a href="o-dashbord.php" class="nav-link">📊 <span style="margin-left:8px;">Dashboard</span></a>
    <div>
        <a href="#" class="nav-link">👨‍🏫 Student Section</a>
        <div style="margin-left:15px; display:flex; flex-direction:column; gap:8px; margin-top:8px;">
            <a href="student-reg.php" class="nav-link" style="font-size:20px">➕ Add Student</a>
            <a href="viewstudent.php" class="nav-link" style="font-size:20px">👁 View Student</a>
        </div>
    </div>
    <div>
        <a href="#" class="nav-link">👩‍🏫 Teacher Section</a>
        <div style="margin-left:15px; display:flex; flex-direction:column; gap:8px; margin-top:8px;">
            <a href="teacherreg.php" class="nav-link" style="font-size:20px">➕ Add Teacher</a>
            <a href="teacherview.php" class="nav-link" style="font-size:20px">👁 View Teacher</a>
        </div>
    </div>
     <div>
            <a href="reports.php" class="nav-link">📑 <span style="margin-left: 8px;">Reports</span></a>
        </div>
    <div><a href="settings.php" class="nav-link">⚙ Settings</a></div>
    <a href="logout.php" class="nav-link" style="color:#dc2626;">🚪 Logout</a>
</div>

<div class="main-content">
    <h2 style="font-size: 32px;">Student Registration</h2>

    <?php
    $message = '';
    $message_type = '';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];
        $parent = $_POST['parent'];
        $parent_contact = $_POST['parent_contact'];
        $grade = $_POST['grade'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $subjects = isset($_POST['subjects']) ? $_POST['subjects'] : [];

        $sql = "INSERT INTO students (first_name, last_name, email, gender, dob, parent_name, parent_contact, grade, contact, address)
                VALUES ('$fname', '$lname', '$email', '$gender', '$dob', '$parent', '$parent_contact', '$grade', '$contact', '$address')";
if (mysqli_query($conn, $sql)) {
    $student_id = mysqli_insert_id($conn);
    foreach ($subjects as $subject) {
        $safe_subject = mysqli_real_escape_string($conn, $subject);

        // Get subject_id from subject name
        $subject_result = mysqli_query($conn, "SELECT subject_id FROM subject WHERE subject_name = '$safe_subject'");
        if ($row = mysqli_fetch_assoc($subject_result)) {
            $subject_id = $row['subject_id'];
            
            // Insert into studentsubject with subject_id and subject_name
            mysqli_query($conn, "INSERT INTO studentsubject (student_id, subject_id, subject_name) 
                                 VALUES ('$student_id', '$subject_id', '$safe_subject')");
        }
    }
    $message = "Student registered successfully with selected subjects.";
    $message_type = "success";
} else {
    $message = "Error: " . mysqli_error($conn);
    $message_type = "error";
}
    }
    ?>

    <form method="POST" action="">
        <div class="form-container">
            <div class="form-header">New Student Registration</div>
           <div class="form-grid">
    <div class="form-group">
        <label>First Name</label>
        <input type="text" name="fname"  required
       pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
       title="Only letters and single spaces allowed between words" minlength="2" maxlength="30">
    </div>

    <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="lname" required pattern="[A-Za-z]+" title="Only letters allowed" minlength="2" maxlength="30">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required title="Enter a valid email">
    </div>

    <div class="form-group">
        <label>Gender</label>
        <select name="gender" required>
            <option value="" disabled selected>Select gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>
    </div>

    <div class="form-group">
        <label>Date of Birth</label>
        <input type="date" name="dob" required max="<?php echo date('Y-m-d', strtotime('-5 years')); ?>" title="Must be at least 5 years old">
    </div>

    <div class="form-group">
        <label>Parent Name</label>
        <input type="text" name="parent" required pattern="[A-Za-z ]+" title="Only letters and spaces allowed" minlength="3" maxlength="50">
    </div>

    <div class="form-group">
        <label>Parent Contact No</label>
        <input type="tel" name="parent_contact" required pattern="[0-9]{10}" title="Enter a 10-digit contact number">
    </div>

    <div class="form-group">
        <label>Grade</label>
        <select name="grade" required>
            <option value="" disabled selected>Select grade</option>
            <?php for ($i = 1; $i <= 12; $i++) echo "<option>Grade $i</option>"; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Contact No</label>
        <input type="tel" name="contact" required pattern="[0-9]{10}" title="Enter a 10-digit contact number">
    </div>
<div class="form-group">
    <label>Address</label>
    <input 
        type="text" 
        name="address" 
        required 
        minlength="5" 
        maxlength="100" 
        pattern="^(?!\d+$).+" 
        title="Address cannot be numbers only and must be 5–100 characters long"
    >
</div>

</div>


            <div class="form-group">
                <label>Subjects</label>
                <div class="subjects">
                    <?php
                    $subject_query = "SELECT subject_name FROM subject";
                    $result = mysqli_query($conn, $subject_query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $subject = htmlspecialchars($row['subject_name']);
                            echo "<label><input type='checkbox' name='subjects[]' value='$subject'> $subject</label>";
                        }
                    } else {
                        echo "<p style='color: red;'>No subjects found in the database.</p>";
                    }
                    ?>
                </div>
            </div>

            <div class="actions">
                <button type="reset" class="btn cancel">Cancel</button>
                <button type="submit" class="btn submit">Save Student Details</button>
            </div>
        </div>
    </form>

    <div id="popupModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <p id="popupMessage"></p>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var message = "<?php echo $message; ?>";
        var message_type = "<?php echo $message_type; ?>";

        if (message) {
            var popupMessage = document.getElementById("popupMessage");
            var popupModal = document.getElementById("popupModal");

            popupMessage.textContent = message;
            popupMessage.className = message_type;

            popupModal.style.display = "block";

            document.querySelector(".close-btn").onclick = function () {
                popupModal.style.display = "none";
            };

            window.onclick = function (event) {
                if (event.target === popupModal) {
                    popupModal.style.display = "none";
                }
            };
        }
    });
</script>

</body>
</html>
