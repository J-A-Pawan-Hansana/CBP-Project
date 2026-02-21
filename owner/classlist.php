<?php
include('../db.php');  // your database connection

// Fetch all class entries
$sql = "SELECT grade, subject, teacher_name, student_count FROM class_list";
$res = $conn->query($sql);

$classData = [];
if ($res && $res->num_rows) {
    while ($r = $res->fetch_assoc()) {
        $g = $r['grade'];
        $classData[$g][] = [
            'grade'   => $r['grade'],
            'subject' => $r['subject'],
            'teacher' => $r['teacher_name'],
            'count'   => $r['student_count']
        ];
    }
}
$conn->close();

// JSON‑encode for JS
$jsClassData = json_encode($classData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class List</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Your existing CSS styles */
      *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
            font-size: 24px;
        }
        body { background: #f4f7fa; color: #333; display: flex; min-height: 100vh; }
        .sidebar { width: 300px; background: #003366; height: 150vh; padding: 20px; position: absolute; top: 0; left: 0; }
        .sidebar h1 { font-size: 36px; font-weight: 600; color: #fff; margin-bottom: 30px; }
        .nav-link { display: flex; align-items: center; color: #fff; font-size: 26px; font-weight: 500;
                    padding: 12px; border-radius: 6px; text-decoration: none; margin-bottom: 8px; transition: .3s; }
        .nav-link:hover { background: #99ccff; color: #003366; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .search-container { background: white; padding: 15px; border-radius: 10px;
                            box-shadow:0 4px 10px rgba(0,0,0,0.05); margin-bottom:20px;
                            display:flex;gap:15px;justify-content:space-between;align-items:flex-end; }
        .form-group { display:flex; flex-direction:column; }
        .form-group label { font-weight:500; color:#003366; font-size:24px; margin-bottom:3px; }
        .form-group select { padding:8px; border-radius:6px; border:1px solid #cae9f5;
                              background:#cae9f5; width:150px; }
        .search-btn { padding:8px 15px; border:none; border-radius:6px; background:#003366;
                      color:white; cursor:pointer; transition:.3s; }
        .search-btn:hover { background:#002244; }
        .table-container { background:white; padding:20px; border-radius:10px;
                           box-shadow:0 4px 10px rgba(0,0,0,0.05); }
        h2 { color:#003366; margin-bottom:15px; text-align:left; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
        th { background:#003366; color:white; }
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
        <h2 style="font-size: 32px;">Subjects & Teachers</h2>

        <!-- Search Section -->
        <div class="search-container">
            <div class="form-group">
                <label for="grade">Select Grade</label>
                <select id="grade">
                    <option value="">Select Grade</option>
                    <?php
                    // Dynamically list distinct grades
                    $allGrades = array_keys($classData);
                    sort($allGrades);
                    foreach ($allGrades as $g) {
                        echo "<option value=\"" . htmlspecialchars($g) . "\">" . htmlspecialchars($g) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <button class="search-btn" onclick="updateTable()">🔍 Search Classes</button>
        </div>

        <!-- Class Data Table -->
        <div class="table-container">
            <h2>🎓 Class List</h2>
            <table>
                <thead>
                    <tr>
                        <th>Grade</th>
                        <th>Subject</th>
                        <th>Teacher's Name</th>
                        <th>Student Count</th>
                    </tr>
                </thead>
                <tbody id="classTableBody">
                    <!-- Dynamic content goes here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Injected from PHP
        const classData = <?php echo $jsClassData; ?>;

        function updateTable() {
            const sel = document.getElementById('grade').value;
            const body = document.getElementById('classTableBody');
            body.innerHTML = ''; // Clear existing rows

            // Filter data based on selected grade
            let rows = sel
                ? (classData[sel] || [])  // Show classes for the selected grade
                : Object.values(classData).flat(); // Show all classes

            if (!rows.length) {
                body.innerHTML = '<tr><td colspan="4">Please select a grade to view details.</td></tr>';
                return;
            }

            // Populate the table with new rows
            rows.forEach(r => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${r.grade}</td>
                    <td>${r.subject}</td>
                    <td>${r.teacher}</td>
                    <td>${r.count}</td>
                `;
                body.appendChild(tr);
            });
        }

        // Initial table load
        updateTable();
    </script>

</body>
</html>
