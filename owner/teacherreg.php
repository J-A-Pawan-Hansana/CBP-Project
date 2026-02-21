<?php include('../db.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $qualification = $_POST['qualification'];
    $subjects = implode(",", $_POST['subjects']);
    
    // Handle file upload for teacher photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = 'uploads/' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    } else {
        $photo = null;
    }
    
    // Insert teacher data into the database
    $sql = "INSERT INTO teachers (first_name, last_name, email, gender, dob, phone, address, qualification, subjects, photo) 
            VALUES ('$first_name', '$last_name', '$email', '$gender', '$dob', '$phone', '$address', '$qualification', '$subjects', '$photo')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "New teacher record created successfully";
        $message_type = "success"; // Success message type
    } else {
        $message = "Error: " . $conn->error;
        $message_type = "error"; // Error message type
    }
    
   
    
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration</title>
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
            background: #003366; /* Dark blue background */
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
            margin-left: 280px; /* Space for sidebar */
            padding: 40px;
            width: calc(100% - 280px);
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

        .photo-upload input {
            border: none;
            padding: 8px;
            background: #cae9f5;
            border-radius: 6px;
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
            background-color: rgb(0,0,0); 
            background-color: rgba(0,0,0,0.4); 
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
            text-align: center;
            border-radius: 8px;
        }

        .modal-content h3 {
            color: #003366;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 32px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .btn {
            padding: 10px 20px;
            background-color: #003366;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }

        .btn:hover {
            background-color: #002244;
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
        <h2 style="font-size: 32px;">Teacher Registration</h2>
        <div class="form-container">
            <div class="form-header">New Teacher Registration</div>
           <form method="POST" enctype="multipart/form-data">
    <div class="form-grid">

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="First Name" required
                   pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
                   title="Only letters and single spaces allowed"
                   maxlength="30">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" placeholder="Last Name" required
                   pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
                   title="Only letters and single spaces allowed"
                   maxlength="30">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" required
                   title="Enter a valid email address">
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
            <input type="date" name="dob" required
                   max="<?= date('Y-m-d', strtotime('-18 years')) ?>"
                   title="You must be at least 18 years old">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="Enter Phone Number" required
                   pattern="[0-9]{10}" maxlength="10"
                   title="Enter a valid 10-digit phone number">
        </div>

        <div class="form-group">
    <label>Address</label>
    <input 
        type="text" 
        name="address" 
        placeholder="Enter Address" 
        required
        minlength="5" 
        maxlength="100"
        pattern="^(?!\d+$).+" 
        title="Address cannot contain only numbers and must be 5–100 characters long"
    >
</div>

<div class="form-group">
    <label>Qualification</label>
    <input 
        type="text" 
        name="qualification" 
        placeholder="Enter Qualification"
        required 
        minlength="2" 
        maxlength="100"
        pattern="^(?!\d+$).+" 
        style="height: 50px; width: 100%; padding: 10px; font-size: 26px;"
        title="Qualification cannot contain only numbers"
    >
</div>


        <div class="form-group photo-upload">
            <label>Upload Photo</label>
            <input type="file" name="photo" accept="image/*"
                   title="Only image files allowed">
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

        $conn->close();
        ?>
         
    </div>

                <div class="actions">
                    <button type="reset" class="btn cancel">Cancel</button>
                    <button type="submit" class="btn submit">Save Teacher Details</button>
                </div>
            </form>
        </div>
        <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3 id="modalMessage"></h3>
           
        </div>
    </div>

    </div>

    <script>
        // Show modal with message
        <?php if(isset($message)): ?>
            var message = "<?php echo $message; ?>";
            var message_type = "<?php echo $message_type; ?>";
            var modal = document.getElementById("myModal");
            var modalMessage = document.getElementById("modalMessage");

            // Set message color based on success or error
            if (message_type === "success") {
                modalMessage.style.color = "green";
            } else {
                modalMessage.style.color = "red";
            }

            modalMessage.textContent = message;
            modal.style.display = "block";
        <?php endif; ?>

        // Close the modal
        function closeModal() {
            var modal = document.getElementById("myModal");
            modal.style.display = "none";
        }

        // Close modal when the user clicks on the close button (x)
        var closeBtn = document.getElementsByClassName("close")[0];
        closeBtn.onclick = function() {
            closeModal();
        }

        // Close modal when the user clicks outside of it
        window.onclick = function(event) {
            var modal = document.getElementById("myModal");
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>
