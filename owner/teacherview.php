<?php
include('../db.php');

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM teachers WHERE id = $delete_id");
    header("Location: teacherview.php");
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $id = $_POST['update_id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $qualification = $_POST['qualification'];
    $subjects = $_POST['subjects'];
    
    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $photoPath = $targetDir . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath);
    }

    // Prepare update query
    if ($photoPath) {
        $stmt = $conn->prepare("UPDATE teachers SET first_name=?, last_name=?, email=?, gender=?, dob=?, phone=?, address=?, qualification=?, subjects=?, photo=? WHERE id=?");
        $stmt->bind_param("ssssssssssi", $fname, $lname, $email, $gender, $dob, $phone, $address, $qualification, $subjects, $photoPath, $id);
    } else {
        $stmt = $conn->prepare("UPDATE teachers SET first_name=?, last_name=?, email=?, gender=?, dob=?, phone=?, address=?, qualification=?, subjects=? WHERE id=?");
        $stmt->bind_param("sssssssssi", $fname, $lname, $email, $gender, $dob, $phone, $address, $qualification, $subjects, $id);
    }

    $stmt->execute();
    $stmt->close();
    header("Location: teacherview.php");
    exit;
}

// Fetch and display all teachers
$sql = "SELECT * FROM teachers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher List</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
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
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 300px;
            background: #003366;
            height: 300vh;
            padding: 20px;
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
            transition: 0.3s;
        }

        .nav-link:hover {
            background: #99ccff;
            color: #003366;
        }

        .main-content {
            margin-left: 300px;
            padding: 40px;
            width: calc(100% - 300px);
        }

        .table-container {
            background: white;
            width: 1500px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        h2 {
            color: #003366;
            margin-bottom: 15px;
            text-align: left;
            font-size: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        th {
            background: #003366;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn.view {
            background: #2a9d8f;
            color: white;
        }

        .btn.update {
            background: #e9c46a;
            color: black;
        }

        .btn.delete {
            background: #e63946;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }

        /* Popup */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .popup-content h3 {
            margin-bottom: 15px;
            color: #003366;
        }

        .popup-content p {
            margin: 8px 0;
        }

        .popup-content img {
            width: 100%;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .close-btn {
            background: #e63946;
            color: white;
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            float: right;
        }

        .update-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.update-form input,
.update-form textarea {
    padding: 10px;
    font-size: 24px;
    border: 1px solid #ccc;
    border-radius: 6px;
    width: 100%;
    outline: none;
    transition: 0.3s;
}

.update-form input:focus,
.update-form textarea:focus {
    border-color: #0077cc;
    box-shadow: 0 0 4px rgba(0, 119, 204, 0.4);
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.form-group {
    display: flex;
    gap: 10px;
}

.form-group input {
    flex: 1;
}

.update-form .btn.update {
    background-color: #0077cc;
    color: white;
    font-weight: 600;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    transition: 0.3s;
}

.update-form .btn.update:hover {
    background-color: #005fa3;
}


    </style>
</head>
<body>

<div class="sidebar">
        <h1>📚 Naithalama <br> <span style="font-size:22px;">Higher Education Center</span></h1>
        <a href="o-dashbord.php" class="nav-link active">📊 <span style="margin-left:8px;">Dashboard</span></a>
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
        <h2 style="font-size: 32px;">View Teacher Details</h2>
        <div  class="table-container">
            <h2>👩‍🏫 Teacher Data List</h2>
            <table>
                <thead>
                    <tr>
                        <th>Teacher ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Qualification</th>
                        <th>Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $row['qualification'] ?></td>
                                <td><?= $row['subjects'] ?></td>
                                <td class='action-buttons'>
                                    <button class='btn view' onclick='showPopup(<?= json_encode($row) ?>)'>👁 View</button>
                                    <button class='btn update' onclick='showUpdate(<?= json_encode($row) ?>)'>✏ Update</button>
                                    <a href="?delete_id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Are you sure you want to delete this teacher?')">🗑 Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan='7'>No records found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- View Popup -->
    <div class="popup" id="popup">
        <div class="popup-content">
           
            <img src="" id="popupImage" alt="Teacher Photo">
            <h3 id="popupName"></h3>
            <p><strong>Email:</strong> <span id="popupEmail"></span></p>
            <p><strong>Gender:</strong> <span id="popupGender"></span></p>
            <p><strong>DOB:</strong> <span id="popupDOB"></span></p>
            <p><strong>Phone:</strong> <span id="popupPhone"></span></p>
            <p><strong>Address:</strong> <span id="popupAddress"></span></p>
            <p><strong>Qualification:</strong> <span id="popupQualification"></span></p>
            <p><strong>Subjects:</strong> <span id="popupSubjects"></span></p>
            <!-- <p><strong>Grade:</strong> <span id="popupGrade"></span></p> -->
            <button class="close-btn" onclick="closePopup()">Close</button>
        </div>
    </div>

    <!-- Update Popup -->
    <div class="popup" id="updatePopup">
    <div class="popup-content">
       <form method="POST" class="update-form" enctype="multipart/form-data">

    <div class="form-header">
        <h3>✏ Update Teacher</h3>
        <button class="close-btn" type="button" onclick="closePopup()">✖</button>
    </div>

    <input type="hidden" name="update_id" id="updateId">

    <div class="form-group">
        <input type="text" name="first_name" id="updateFname" placeholder="First Name" required
               pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
               title="Only letters and single spaces allowed"
               maxlength="30">
        <input type="text" name="last_name" id="updateLname" placeholder="Last Name" required
               pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
               title="Only letters and single spaces allowed"
               maxlength="30">
    </div>

    <input type="email" name="email" id="updateEmail" placeholder="Email" required
           title="Enter a valid email address">

    <div class="form-group">
        <input type="text" name="gender" id="updateGender" placeholder="Gender" required
               pattern="^(Male|Female)$"
               title="Only 'Male' or 'Female' allowed">
        <input type="date" name="dob" id="updateDOB" placeholder="Date of Birth" required
               max="<?= date('Y-m-d', strtotime('-18 years')) ?>"
               title="Teacher must be at least 18 years old">
    </div>

    <input type="tel" name="phone" id="updatePhone" placeholder="Phone Number" required
           pattern="[0-9]{10}" maxlength="10"
           title="Enter a 10-digit phone number">

    <textarea name="address" id="updateAddress" placeholder="Address" rows="2" required
              minlength="5" maxlength="100"
              title="Address must be 5–100 characters long"></textarea>

    <input type="text" name="qualification" id="updateQualification" placeholder="Qualification" required
           minlength="2" maxlength="100"
           title="Enter a valid qualification">

    <textarea name="subjects" id="updateSubjects" placeholder="Subjects" rows="2" required
              minlength="2" maxlength="100"
              title="List subjects separated by commas"></textarea>

            <input type="file" name="photo" accept=".jpg, .jpeg, .png" 
       title="Upload JPG or PNG image (max 2MB)">



    <button type="submit" class="btn update">Save Changes</button>
</form>

    </div>
</div>

    </div>

    <script>
        function showPopup(data) {
            document.getElementById('popup').style.display = 'flex';
            document.getElementById('popupImage').src =  data.photo;
            document.getElementById('popupName').textContent = data.first_name + " " + data.last_name;
            document.getElementById('popupEmail').textContent = data.email;
            document.getElementById('popupGender').textContent = data.gender;
            document.getElementById('popupDOB').textContent = data.dob;
            document.getElementById('popupPhone').textContent = data.phone;
            document.getElementById('popupAddress').textContent = data.address;
            document.getElementById('popupQualification').textContent = data.qualification;
            document.getElementById('popupSubjects').textContent = data.subjects;
            document.getElementById('popupGrade').textContent   = data.grade;
        }

        function showUpdate(data) {
            document.getElementById('updatePopup').style.display = 'flex';
            document.getElementById('updateId').value = data.id;
            document.getElementById('updateFname').value = data.first_name;
            document.getElementById('updateLname').value = data.last_name;
            document.getElementById('updateEmail').value = data.email;
            document.getElementById('updateGender').value = data.gender;
            document.getElementById('updateDOB').value = data.dob;
            document.getElementById('updatePhone').value = data.phone;
            document.getElementById('updateAddress').value = data.address;
            document.getElementById('updateQualification').value = data.qualification;
            document.getElementById('updateSubjects').value = data.subjects;
        }

        function closePopup() {
            document.getElementById('popup').style.display = 'none';
            document.getElementById('updatePopup').style.display = 'none';
        }
    </script>
</body>
</html>
