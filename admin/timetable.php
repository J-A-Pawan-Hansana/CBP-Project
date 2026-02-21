<?php
session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Autofill teacher
    if (isset($_POST['get_teacher'])) {
        header('Content-Type: application/json');
        $grade = $_POST['grade'] ?? '';
        $subject = $_POST['subject'] ?? '';

        if ($grade && $subject) {
            $stmt = $conn->prepare("SELECT teacher_name FROM class_list WHERE grade = ? AND subject = ? LIMIT 1");
            $stmt->bind_param("ss", $grade, $subject);
            $stmt->execute();
            $stmt->bind_result($teacher);
            $teacher_found = $stmt->fetch();
            echo json_encode(['teacher' => $teacher_found ? $teacher : '']);
        } else {
            echo json_encode(['teacher' => '']);
        }
        exit;
    }

    // Add or Update timetable
    $grade = $_POST['grade'];
    $subject = $_POST['subject'];
    $teacher = $_POST['teacher'];
    $day = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    header('Content-Type: application/json');

    // Basic validation
    if ($start_time >= $end_time) {
        echo json_encode(['status' => 'error', 'message' => 'End Time must be after Start Time.']);
        exit;
    }

    // ✅ CHECK if teacher already assigned same grade/day/time overlap
    if (!empty($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("SELECT COUNT(*) FROM timetable 
                                WHERE teacher_name=? AND day=? AND id!=? 
                                AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))");
        $stmt->bind_param("ssisss", $teacher, $day, $id, $end_time, $start_time, $start_time, $end_time);
    } else {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM timetable 
                                WHERE teacher_name=? AND day=? 
                                AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))");
        $stmt->bind_param("ssssss", $teacher, $day, $end_time, $start_time, $start_time, $end_time);
    }

    $stmt->execute();
    $stmt->bind_result($overlap_count);
    $stmt->fetch();
    $stmt->close();

    if ($overlap_count > 0) {
        echo json_encode(['status' => 'error', 'message' => 'This teacher is already assigned to another class during this time.']);
        exit;
    }

    // ✅ Check if same grade and subject already assigned for that time/day
    if (!empty($_POST['id'])) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM timetable 
                                WHERE grade=? AND subject=? AND day=? AND id!=? 
                                AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))");
        $stmt->bind_param("sssissss", $grade, $subject, $day, $id, $end_time, $start_time, $start_time, $end_time);
    } else {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM timetable 
                                WHERE grade=? AND subject=? AND day=? 
                                AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))");
        $stmt->bind_param("sssssss", $grade, $subject, $day, $end_time, $start_time, $start_time, $end_time);
    }

    $stmt->execute();
    $stmt->bind_result($class_overlap);
    $stmt->fetch();
    $stmt->close();

    if ($class_overlap > 0) {
        echo json_encode(['status' => 'error', 'message' => 'This class and subject are already scheduled at that time.']);
        exit;
    }

    // ✅ Proceed with Insert or Update
    if (!empty($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE timetable SET grade=?, subject=?, teacher_name=?, day=?, start_time=?, end_time=? WHERE id=?");
        $stmt->bind_param("ssssssi", $grade, $subject, $teacher, $day, $start_time, $end_time, $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Timetable updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update timetable']);
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO timetable (grade, subject, teacher_name, day, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $grade, $subject, $teacher, $day, $start_time, $end_time);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Timetable assigned successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to assign timetable']);
        }
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM timetable WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Timetable deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete timetable']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
    $result = $conn->query("SELECT * FROM timetable ORDER BY day, start_time");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

$subjectResult = $conn->query("SELECT * FROM subject");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Timetable Management</title>
    <style>
        /* Your CSS here, unchanged */
        /* (Use your existing CSS from your code for brevity) */
        * {
            margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif;font-size: 24px;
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
            height: 800vh;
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
        label, select, input, button {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }
        input, select {
            padding: 12px;
            font-size: 20px;
            border: 2px solid #003366;
            border-radius: 6px;
            background-color: #f9f9f9;
        }
        input:focus, select:focus {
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
            text-transform: uppercase;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background:#003366;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        .edit-btn, .delete-btn {
            padding: 6px 12px;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 20px;
        }
        .edit-btn {
            background-color: #f39c12;
        }
        .edit-btn:hover {
            background-color: #e67e22;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
        /* Popup styles */
        #editPopup, #popupOverlay, #messagePopup { display: none; }
        #popupOverlay {
            position: fixed;
            top:0; left:0; width:100%; height:100%;
            background: rgba(0,0,0,0.3);
            z-index: 1000;
        }
        #editPopup {
            position: absolute;
            top: 20%; left: 50%;
            transform: translate(-50%, -20%);
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            width: 400px;
            z-index: 1001;
        }
        #editPopup .close-btn {
            cursor: pointer;
            color: red;
            font-size: 20px;
            float: right;
        }
        #messagePopup {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 400px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            z-index: 2000;
        }
        #messagePopup.success { background-color: #4CAF50; color: white; }
        #messagePopup.error { background-color: #f44336; color: white; }
        #messageClose {
            position: absolute;
            top: 5px; right: 10px;
            font-weight: bold;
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
        <h2>Assign Timetable</h2>
        <form id="assignForm">
            <label for="grade">Grade:</label>
            <select id="grade" name="grade" required>
                <option value="">Select Grade</option>
                <?php for ($i=1; $i<=12; $i++): ?>
                <option value="Grade <?= $i ?>">Grade <?= $i ?></option>
                <?php endfor; ?>
            </select>

            <label for="subject">Subject:</label>
            <select id="subject" name="subject" required>
                <option value="">Select Subject</option>
                <?php 
                $subjectResult->data_seek(0);
                while ($row = $subjectResult->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['subject_name']) ?>"><?= htmlspecialchars($row['subject_name']) ?></option>
                <?php endwhile; ?>
            </select>

            <label for="teacher">Teacher:</label>
            <input type="text" id="teacher" name="teacher" required placeholder="Teacher Name" readonly />

            <label for="day">Day:</label>
            <select id="day" name="day" required>
                <option value="" disabled selected>Select Day</option>
                <option value="Sunday">Sunday</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
            </select>

            <label for="start_time">Start Time:</label>
            <input type="time" name="start_time" id="start_time" required>

            <label for="end_time">End Time:</label>
            <input type="time" name="end_time" id="end_time" required>

            <button type="submit">Assign</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Grade</th><th>Subject</th><th>Teacher</th><th>Day</th><th>Start</th><th>End</th><th>Actions</th>
                </tr>
            </thead>
            <tbody id="timetableBody"></tbody>
        </table>
    </div>
</div>

<!-- Edit Popup -->
<div id="popupOverlay"></div>
<div id="editPopup">
    <div>
        <span class="close-btn" onclick="closePopup()">×</span>
        <h2>Edit Timetable</h2>
    </div>
    <form id="editForm">
        <input type="hidden" name="id" id="editEntryId">
        <label>Grade:</label>
        <select name="grade" id="editGrade" required>
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="Grade <?= $i ?>">Grade <?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>Subject:</label>
        <select name="subject" id="editSubject" required>
            <?php 
            $subjectResult->data_seek(0);
            while ($row = $subjectResult->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['subject_name']) ?>"><?= htmlspecialchars($row['subject_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Teacher:</label>
        <input type="text" name="teacher" id="editTeacher" required
               pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
               title="Only letters and single spaces allowed"
               maxlength="50">

        <label>Day:</label>
        <select name="day" id="editDay" required>
            <option value="" disabled>Select Day</option>
            <option value="Sunday">Sunday</option>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
        </select>

        <label>Start Time:</label>
        <input type="time" name="start_time" id="editStartTime" required>

        <label>End Time:</label>
        <input type="time" name="end_time" id="editEndTime" required>

        <button type="submit">Save Changes</button>
    </form>
</div>

<!-- Message Popup -->
<div id="messagePopup" style="display:none;">
    <div id="messageContent">
        <span id="messageClose" onclick="closeMessagePopup()">×</span>
        <p id="messageText"></p>
    </div>
</div>

<script>
const gradeSelect = document.getElementById('grade');
const subjectSelect = document.getElementById('subject');
const teacherInput = document.getElementById('teacher');
const assignForm = document.getElementById('assignForm');
const timetableBody = document.getElementById('timetableBody');

function fetchTeacher() {
    const grade = gradeSelect.value;
    const subject = subjectSelect.value;

    if (!grade || !subject) {
        teacherInput.value = '';
        return;
    }

    const formData = new FormData();
    formData.append('get_teacher', '1');
    formData.append('grade', grade);
    formData.append('subject', subject);

    fetch('timetable.php', {  // Explicit PHP filename
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        teacherInput.value = data.teacher || '';
    })
    .catch(() => {
        teacherInput.value = '';
    });
}

gradeSelect.addEventListener('change', fetchTeacher);
subjectSelect.addEventListener('change', fetchTeacher);

function validateTime(start, end) {
    if (start && end && start >= end) {
        alert("End Time must be after Start Time.");
        return false;
    }
    return true;
}

assignForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const start = document.getElementById('start_time').value;
    const end = document.getElementById('end_time').value;

    if (!validateTime(start, end)) return;

    const formData = new FormData(assignForm);

    fetch('timetable.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        showMessagePopup(data.message, data.status);
        if (data.status === 'success') {
            assignForm.reset();
            teacherInput.value = '';
            loadTimetable();
        }
    })
    .catch(() => showMessagePopup('Error submitting form', 'error'));
});

function loadTimetable() {
    fetch('timetable.php?fetch=1')
        .then(res => res.json())
        .then(data => {
            timetableBody.innerHTML = '';
            data.forEach(item => {
                timetableBody.innerHTML += `
                    <tr>
                        <td>${item.grade}</td>
                        <td>${item.subject}</td>
                        <td>${item.teacher_name}</td>
                        <td>${item.day}</td>
                        <td>${item.start_time}</td>
                        <td>${item.end_time}</td>
                        <td>
                            <button class="edit-btn" onclick="editEntry(${item.id})">Edit</button>
                            <button class="delete-btn" onclick="deleteEntry(${item.id})">Delete</button>
                        </td>
                    </tr>
                `;
            });
        });
}

loadTimetable();

// Edit popup functionality
const popupOverlay = document.getElementById('popupOverlay');
const editPopup = document.getElementById('editPopup');
const editForm = document.getElementById('editForm');

function openPopup() {
    popupOverlay.style.display = 'block';
    editPopup.style.display = 'block';
}

function closePopup() {
    popupOverlay.style.display = 'none';
    editPopup.style.display = 'none';
}

function editEntry(id) {
    fetch('timetable.php?fetch=1')
        .then(res => res.json())
        .then(data => {
            const entry = data.find(item => item.id == id);
            if (entry) {
                document.getElementById('editEntryId').value = entry.id;
                document.getElementById('editGrade').value = entry.grade;
                document.getElementById('editSubject').value = entry.subject;
                document.getElementById('editTeacher').value = entry.teacher_name;
                document.getElementById('editDay').value = entry.day;
                document.getElementById('editStartTime').value = entry.start_time;
                document.getElementById('editEndTime').value = entry.end_time;
                openPopup();
            }
        });
}

editForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const start = document.getElementById('editStartTime').value;
    const end = document.getElementById('editEndTime').value;

    if (!validateTime(start, end)) return;

    const formData = new FormData(editForm);
    formData.append('id', document.getElementById('editEntryId').value);

    fetch('timetable.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        showMessagePopup(data.message, data.status);
        if (data.status === 'success') {
            closePopup();
            loadTimetable();
        }
    })
    .catch(() => showMessagePopup('Error updating entry', 'error'));
});

function deleteEntry(id) {
    if (confirm('Are you sure you want to delete this timetable entry?')) {
        fetch(`timetable.php?delete=${id}`)
        .then(res => res.json())
        .then(data => {
            showMessagePopup(data.message, data.status);
            if (data.status === 'success') {
                loadTimetable();
            }
        })
        .catch(() => showMessagePopup('Error deleting entry', 'error'));
    }
}

// Message popup
const messagePopup = document.getElementById('messagePopup');
const messageText = document.getElementById('messageText');

function showMessagePopup(message, status) {
    messageText.textContent = message;
    messagePopup.className = status === 'success' ? 'success' : 'error';
    messagePopup.style.display = 'block';
}

function closeMessagePopup() {
    messagePopup.style.display = 'none';
}
</script>

</body>
</html>
