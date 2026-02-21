<?php
$contentFile = 'content.json';
$uploadDir = 'uploads/';
$data = ["about" => "", "subjects" => [], "teachers" => []];

if (file_exists($contentFile)) {
    $data = json_decode(file_get_contents($contentFile), true);
}

function uploadImage($fieldName, $index) {
    global $uploadDir;
    if (isset($_FILES[$fieldName]['tmp_name'][$index]) && is_uploaded_file($_FILES[$fieldName]['tmp_name'][$index])) {
        $filename = uniqid() . '_' . basename($_FILES[$fieldName]['name'][$index]);
        $targetPath = $uploadDir . $filename;
        move_uploaded_file($_FILES[$fieldName]['tmp_name'][$index], $targetPath);
        return $targetPath;
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['about'] = $_POST['about'];

    $data['subjects'] = [];
    foreach ($_POST['subject_title'] as $i => $title) {
        if (trim($title) === "") continue;
        $image = uploadImage('subject_image', $i) ?? $_POST['existing_subject_image'][$i];
        $data['subjects'][] = [
            "title" => $title,
            "description" => $_POST['subject_description'][$i],
            "image" => $image
        ];
    }

    $data['teachers'] = [];
    foreach ($_POST['teacher_name'] as $i => $name) {
        if (trim($name) === "") continue;
        $image = uploadImage('teacher_image', $i) ?? $_POST['existing_teacher_image'][$i];
        $data['teachers'][] = [
            "name" => $name,
            "subject" => $_POST['teacher_subject'][$i],
            "position" => $_POST['teacher_position'][$i],
            "image" => $image
        ];
    }

    file_put_contents($contentFile, json_encode($data, JSON_PRETTY_PRINT));
    echo "<script>alert('Webpage updated successfully!'); location.href='update-webpage.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Webpage Content</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
            align-items: flex-start;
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

        h2, h4 {
            color: #003366;
            margin-bottom: 20px;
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

        input, select, textarea {
            width: 100%;
            padding: 12px;
            font-size: 20px;
            border: 2px solid #003366;
            border-radius: 6px;
            margin-top: 8px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #0066cc;
            background-color: #fff;
            outline: none;
        }

        .section-block {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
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
        <h2>Update Webpage Content</h2>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="about">About Us</label>
                <textarea name="about" id="about" rows="5"></textarea>
            </div>

            <h4>Subjects</h4>
            <div class="section-block">
                <input type="text" name="subject_title[]" placeholder="Title">
                <input type="text" name="subject_description[]" placeholder="Description">
                <input type="file" name="subject_image[]">
            </div>
         

            <h4>Teachers</h4>
            <div class="section-block">
                <input type="text" name="teacher_name[]" placeholder="Name">
                <input type="text" name="teacher_subject[]" placeholder="Subject">
                <input type="text" name="teacher_position[]" placeholder="Position">
                <input type="file" name="teacher_image[]">
            </div>
          

            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>

</body>
</html>