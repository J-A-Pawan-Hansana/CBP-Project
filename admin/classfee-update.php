<?php
include '../db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update Fee
    if (isset($_POST['update_fee'])) {
        $subjectId = $_POST['subject_id'];
        $newFee = $_POST['fee'];
        $stmt = $conn->prepare("UPDATE subject SET fee = ? WHERE subject_id = ?");
        $stmt->bind_param("di", $newFee, $subjectId);
        $message = $stmt->execute() ? "Fee updated successfully!" : "Failed to update fee.";
        $stmt->close();
    }

    // Add New Subject
    if (isset($_POST['add_subject'])) {
        $newSubject = trim($_POST['new_subject']);
        $newFee = $_POST['new_fee'];
        $check = $conn->prepare("SELECT subject_id FROM subject WHERE subject_name = ?");
        $check->bind_param("s", $newSubject);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $message = "Subject already exists!";
        } else {
            $stmt = $conn->prepare("INSERT INTO subject (subject_name, fee) VALUES (?, ?)");
            $stmt->bind_param("sd", $newSubject, $newFee);
            $message = $stmt->execute() ? "New subject added!" : "Failed to add subject.";
            $stmt->close();
        }
        $check->close();
    }

    // Delete Subject
    if (isset($_POST['delete_subject'])) {
        $subjectId = $_POST['subject_id'];
        $stmt = $conn->prepare("DELETE FROM subject WHERE subject_id = ?");
        $stmt->bind_param("i", $subjectId);
        $message = $stmt->execute() ? "Subject deleted successfully!" : "Failed to delete subject.";
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Subject Fee</title>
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
            background: #f9f9f9;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 1000px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th {
            background: #003366;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        input[type="text"], input[type="number"] {
            padding: 6px;
            width: 140px;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .update-btn {
            background-color: #007bff;
            color: white;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            margin-left: 8px;
        }

        .add-btn {
            background-color: #28a745;
            color: white;
        }

        .message {
            background: #28a745;
            color: white;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            position: relative;
            font-weight: bold;
        }

        .close-msg {
            float: right;
            background: none;
            border: none;
            font-size: 20px;
            font-weight: bold;
            color: white;
            cursor: pointer;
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
        <h1>Update Subject Fees</h1>

        <?php if ($message): ?>
            <div class="message" id="msgBox">
                <?= htmlspecialchars($message) ?>
                <button class="close-msg" onclick="document.getElementById('msgBox').style.display='none'">&times;</button>
            </div>
        <?php endif; ?>

        <table>
            <tr>
                <th>Subject</th>
                <th>Fee (Rs.)</th>
                <th>Actions</th>
            </tr>
            <?php
            $result = $conn->query("SELECT subject_id, subject_name, fee FROM subject ORDER BY subject_name ASC");
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <form method="POST">
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td><input type="number" name="fee" step="0.01" value="<?= $row['fee'] ?>" required></td>
                    <td>
                        <input type="hidden" name="subject_id" value="<?= $row['subject_id'] ?>">
                        <button type="submit" name="update_fee" class="update-btn">Update</button>
                        <button type="submit" name="delete_subject" class="delete-btn" onclick="return confirm('Delete this subject?');">Delete</button>
                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
        </table>

        <div class="add-form" style="margin-top: 40px;">
            <h2>Add New Subject</h2>
            <form method="POST" style="display: flex; gap: 10px; align-items: center; margin-top: 15px;">
                <input type="text" name="new_subject" placeholder="Subject Name" required>
                <input type="number" name="new_fee" placeholder="Fee" step="0.01" required>
                <button type="submit" name="add_subject" class="add-btn">Add Subject</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
