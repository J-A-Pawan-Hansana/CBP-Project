<?php
session_start();
require '../db.php';

// Get subjects list
$subjects = [];
$result = $conn->query("SELECT DISTINCT subject_name FROM subject");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row['subject_name'];
    }
}

// AJAX handler for fetching latest student count
if (isset($_GET['action']) && $_GET['action'] === 'get_student_count') {
    $grade = $_GET['grade'] ?? '';
    $subject = $_GET['subject'] ?? '';

    $studentCount = 0;
    if ($grade && $subject) {
        $stmt = $conn->prepare("
            SELECT COUNT(DISTINCT s.id)
            FROM students s
            INNER JOIN studentsubject ss ON s.id = ss.student_id
            WHERE ss.subject_name = ? AND s.grade = ?
        ");
        $stmt->bind_param("ss", $subject, $grade);
        $stmt->execute();
        $stmt->bind_result($studentCount);
        $stmt->fetch();
        $stmt->close();
    }

    header('Content-Type: application/json');
    echo json_encode(['studentCount' => (int)$studentCount]);
    exit;
}

// Variables for pre-filling form when selecting grade and subject (main form)
$selectedGrade = $_POST['grade'] ?? '';
$selectedSubject = $_POST['subject'] ?? '';
$fetchedTeacher = '';
$fetchedStudentCount = 0;

if ($selectedGrade !== '' && $selectedSubject !== '') {
    $stmt = $conn->prepare("SELECT first_name, last_name FROM teachers WHERE subjects = ? LIMIT 1");
    $stmt->bind_param("s", $selectedSubject);
    $stmt->execute();
    $stmt->bind_result($firstName, $lastName);
    if ($stmt->fetch()) {
        $fetchedTeacher = trim($firstName . ' ' . $lastName);
    }
    $stmt->close();

    $stmt2 = $conn->prepare("
        SELECT COUNT(DISTINCT s.id)
        FROM students s
        INNER JOIN studentsubject ss ON s.id = ss.student_id
        WHERE ss.subject_name = ? AND s.grade = ?
    ");
    $stmt2->bind_param("ss", $selectedSubject, $selectedGrade);
    $stmt2->execute();
    $stmt2->bind_result($studentCount);
    if ($stmt2->fetch()) {
        $fetchedStudentCount = $studentCount;
    }
    $stmt2->close();
}

// Insert handler
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save"])) {
    $grade = $_POST["grade"];
    $subject = $_POST["subject"];
    $teacher = $_POST["teacher"];
    $studentCount = (int)$_POST["studentCount"];

    $stmt = $conn->prepare("INSERT INTO class_list (grade, subject, teacher_name, student_count) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $grade, $subject, $teacher, $studentCount);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Delete handler
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM class_list WHERE id = $id");
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Update handler
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $id = (int)$_POST["id"];
    $grade = $_POST["grade"];
    $subject = $_POST["subject"];
    $teacher = $_POST["teacher"];
    $studentCount = (int)$_POST["studentCount"];

    $stmt = $conn->prepare("UPDATE class_list SET grade=?, subject=?, teacher_name=?, student_count=? WHERE id=?");
    $stmt->bind_param("sssii", $grade, $subject, $teacher, $studentCount, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Assign Class List</title>
<style>
/* CSS omitted for brevity — same as your styles */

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
            height: 500vh;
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
    margin-left: 350px;
    padding: 40px;
    flex-grow: 1;
    background: #fff;
    max-width: 1100px;
    width: 100%;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h2 {
    color: #003366;
    margin-bottom: 20px;
}
form > .form-group {
    margin-bottom: 15px;
}
label {
    display: block;
    margin-bottom: 6px;
    color: #003366;
    font-weight: bold;
}
select, input[type="text"], input[type="number"] {
    width: 100%;
    padding: 8px 10px;
    font-size: 20px;
    border: 2px solid #003366;
    border-radius: 5px;
    background: #f9f9f9;
}
select:focus, input:focus {
    outline: none;
    background: white;
    border-color: #0066cc;
}
button {
    background: #003366;
    color: white;
    border: none;
    padding: 12px 25px;
    cursor: pointer;
    font-weight: bold;
    border-radius: 6px;
    text-transform: uppercase;
}
button:hover {
    background: #0056b3;
}
table {
    margin-top: 30px;
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
th {
    background: #003366;
    color: white;
}
tr:nth-child(even) {
    background: #f2f2f2;
}
.edit-btn, .delete-btn {
    cursor: pointer;
    padding: 6px 12px;
    color: white;
    border-radius: 4px;
    border: none;
}
.edit-btn {
    background-color: #f39c12;
    margin-right: 5px;
}
.edit-btn:hover {
    background-color: #e67e22;
}
.delete-btn {
    background-color: #e74c3c;
    text-decoration: none;
    display: inline-block;
    line-height: 20px;
}
.delete-btn:hover {
    background-color: #c0392b;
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
    <h2>Assign Class List</h2>

    <form method="POST" id="classForm">
        <div class="form-group">
            <label for="grade">Grade:</label>
            <select name="grade" id="grade" required onchange="this.form.submit()">
                <option value="">-- Select Grade --</option>
                <?php
                for ($i = 1; $i <= 12; $i++) {
                    $selected = ($selectedGrade === "Grade $i") ? 'selected' : '';
                    echo "<option value='Grade $i' $selected>Grade $i</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="subject">Subject:</label>
            <select name="subject" id="subject" required onchange="this.form.submit()">
                <option value="">-- Select Subject --</option>
                <?php
                foreach ($subjects as $subj) {
                    $selected = ($selectedSubject === $subj) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($subj) . "' $selected>" . htmlspecialchars($subj) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="teacher">Teacher Name:</label>
            <input type="text" name="teacher" id="teacher" required
                   value="<?php echo htmlspecialchars($fetchedTeacher); ?>"
                   pattern="^[A-Z][a-z]+(?: [A-Z][a-z]+)*$"
                   title="Start with uppercase. Only letters and single spaces allowed"
                   maxlength="50">
        </div>

        <div class="form-group">
            <label for="studentCount">Student Count:</label>
            <input type="number" name="studentCount" id="studentCount" required
                   min="1" max="2000" step="1"
                   value="<?php echo htmlspecialchars($fetchedStudentCount); ?>"
                   title="Enter a whole number between 1 and 2000">
        </div>

        <button type="submit" name="save">Assign Class</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Grade</th>
                <th>Subject</th>
                <th>Teacher</th>
                <th>Student Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM class_list ORDER BY id DESC");
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>" . htmlspecialchars($row['grade']) . "</td>
                <td>" . htmlspecialchars($row['subject']) . "</td>
                <td>" . htmlspecialchars($row['teacher_name']) . "</td>
                <td>" . htmlspecialchars($row['student_count']) . "</td>
                <td>
                    <button type='button' class='edit-btn' 
                        onclick='openEditPopup(" 
                        . $row['id'] . ", \"" 
                        . addslashes($row['grade']) . "\", \"" 
                        . addslashes($row['subject']) . "\", \"" 
                        . addslashes($row['teacher_name']) . "\")'>Edit</button>
                    <a href='?delete=" . $row['id'] . "' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<!-- Edit Popup -->
<div id="editPopup" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; border:2px solid #003366; padding:20px; z-index:1000; border-radius:8px; width:350px; box-shadow: 0 8px 30px rgba(0,0,0,0.2);">
    <h3 style="color:#003366; margin-bottom: 15px;">Edit Class</h3>
    <form method="POST" id="editForm">
        <input type="hidden" name="id" id="edit-id">

        <label for="edit-grade">Grade:</label>
        <select name="grade" id="edit-grade" required readonly>
            <?php
            for ($i = 1; $i <= 12; $i++) {
                echo "<option value='Grade $i'>Grade $i</option>";
            }
            ?>
        </select>

        <label for="edit-subject">Subject:</label>
        <select name="subject" id="edit-subject" required readonly>
            <?php
            foreach ($subjects as $subject) {
                echo "<option value='" . htmlspecialchars($subject) . "'>" . htmlspecialchars($subject) . "</option>";
            }
            ?>
        </select>

        <label for="edit-teacher">Teacher Name:</label>
        <input type="text" name="teacher" id="edit-teacher" required
               pattern="^[A-Z][a-z]+(?: [A-Z][a-z]+)*$"
               title="Start with uppercase. Only letters and single spaces allowed"
               maxlength="50">

        <label for="edit-studentCount">Student Count:</label>
        <input type="number" name="studentCount" id="edit-studentCount" required min="1" max="2000" step="1" readonly>

        <div style="margin-top:15px; text-align: right;">
            <button type="submit" name="update" style="background:#f39c12; color:white; border:none; padding:8px 20px; border-radius:4px; cursor:pointer;">Update</button>
            <button type="button" onclick="closeEditPopup()" style="background:gray; color:white; border:none; padding:8px 20px; border-radius:4px; cursor:pointer; margin-left: 10px;">Cancel</button>
        </div>
    </form>
</div>

<!-- Overlay -->
<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999;"></div>

<script>
function openEditPopup(id, grade, subject, teacher) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-grade').value = grade;
    document.getElementById('edit-subject').value = subject;
    document.getElementById('edit-teacher').value = teacher;

    // Fetch latest student count via AJAX
    fetch(`?action=get_student_count&grade=${encodeURIComponent(grade)}&subject=${encodeURIComponent(subject)}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit-studentCount').value = data.studentCount || 0;
        })
        .catch(err => {
            console.error('Error fetching student count:', err);
            document.getElementById('edit-studentCount').value = 0;
        });

    document.getElementById('editPopup').style.display = 'block';
    document.getElementById('overlay').style.display = 'block';
}

function closeEditPopup() {
    document.getElementById('editPopup').style.display = 'none';
    document.getElementById('overlay').style.display = 'none';
}
</script>

</body>
</html>
