<?php
session_start();
// Include the database connection
require '../db.php';

$successMessage = '';  // Variable to store the success message
$errorMessage = '';  // Variable to store the error message

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    // Get form input values
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password before saving
    $role = $_POST['role'];

    // Check if the email already exists
    $checkEmailQuery = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkEmailQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // If email exists, show error message
        $errorMessage = "Email is already registered. Please use a different email.";
    } else {
        // Prepare the SQL statement to insert the user data into the 'users' table
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $password, $role); // Bind parameters to the SQL statement

        // Execute the query and check if the insertion was successful
        if ($stmt->execute()) {
            $successMessage = "User added successfully!";
        } else {
            $errorMessage = "Error adding user: " . $stmt->error;
        }
    }

    // Close the prepared statement and the database connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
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
            width: calc(100% - 300px);
            
            display: grid;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            width: 100%;
            width: 1000px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .form-header {
            font-size: 32px;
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
            font-size: 20px;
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
        <h2 style="font-size: 32px;">Add New User</h2>

        <!-- Success Message Box -->
        <?php if ($successMessage): ?>
        <div class="message success-message" id="success-message">
            <?php echo $successMessage; ?>
            <button onclick="closeMessage('success-message')">×</button>
        </div>
        <?php endif; ?>

        <!-- Error Message Box -->
        <?php if ($errorMessage): ?>
        <div class="message error-message" id="error-message">
            <?php echo $errorMessage; ?>
            <button onclick="closeMessage('error-message')">×</button>
        </div>
        <?php endif; ?>

        <form action="add-users.php" method="POST" class="form-container">
            <div class="form-header">New User Registration</div>
            <div class="form-grid">
    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required
               pattern="^[a-zA-Z0-9_]{4,20}$"
               title="Username must be 4-20 characters, letters, numbers, or underscores only">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required
               title="Please enter a valid email address">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required
               pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]{6,}$"
               title="Password must be at least 6 characters with at least one letter and one number">
    </div>

    <div class="form-group">
        <label>Role</label>
        <input type="text" name="role" required
               pattern="^[A-Za-z\s]{3,30}$"
               title="Role must be 3-30 characters, letters and spaces only">
    </div>
</div>

            <div class="actions">
                <button type="reset" class="btn cancel">Cancel</button>
                <button type="submit" class="btn submit" name="submit">Add User</button>
            </div>
        </form>
    </div>
    </div>

    <!-- Modal -->
  

    <script>
        // Function to close the message (success or error)
        function closeMessage(messageId) {
            document.getElementById(messageId).style.display = 'none';
        }

      
    </script>

   
</body>
</html>
