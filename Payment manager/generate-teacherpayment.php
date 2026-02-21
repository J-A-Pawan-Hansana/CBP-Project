<?php
include '../db.php';

$selectedGrade = '';
$selectedSubjectName = '';
$selectedMonth = '';
$students = [];
$currentMonthCount = 0;
$previousMonthCount = 0;
$totalStudentCount = 0;
$paidCount = 0;
$unpaidCount = 0;
$feePerStudent = 0;
$teacherOptions = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['filter'])) {
    $selectedGrade = $_POST['grade'];
    $selectedSubjectName = $_POST['subject'];
    $selectedMonth = $_POST['month'];

    // Get month numbers for current and previous month
    $selectedMonthNumber = (int)DateTime::createFromFormat('F', $selectedMonth)->format('n');
    $selectedYear = (int)date('Y');

    $prevMonthNumber = $selectedMonthNumber - 1;
    $prevMonthYear = $selectedYear;
    if ($prevMonthNumber == 0) {
        $prevMonthNumber = 12;
        $prevMonthYear--;
    }
    $prevMonthName = DateTime::createFromFormat('!n', $prevMonthNumber)->format('F');

    // 1. Fetch students who paid for current month
    $stmt = $conn->prepare("
        SELECT cf.id, cf.student_name, cf.grade, cf.months, cf.total_fee, cf.status
        FROM classfee cf
        JOIN classfee_subjects cs ON cf.id = cs.classfee_id
        WHERE cf.grade = ? AND cf.months = ? AND cs.subject_name = ?");
    $stmt->bind_param("sss", $selectedGrade, $selectedMonth, $selectedSubjectName);
    $stmt->execute();
    $result = $stmt->get_result();
    $students_current = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // 2. Count current month payments
    $currentMonthCount = count($students_current);

    // 3. Fetch students who paid last month's fee during current month (paid_on in current month, months = previous month)
    $stmt = $conn->prepare("
        SELECT cf.id, cf.student_name, cf.grade, cf.months, cf.total_fee, cf.status
        FROM classfee cf
        JOIN classfee_subjects cs ON cf.id = cs.classfee_id
        WHERE cf.grade = ? AND cs.subject_name = ? 
        AND cf.months = ? AND YEAR(cf.paid_on) = ? AND MONTH(cf.paid_on) = ?");
    $stmt->bind_param("sssii", $selectedGrade, $selectedSubjectName, $prevMonthName, $selectedYear, $selectedMonthNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    $students_prev_paid_this_month = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $previousMonthCount = count($students_prev_paid_this_month);

    // Merge both current and previous paid students for display
    $students = array_merge($students_current, $students_prev_paid_this_month);

    // 4. Get total student count for selected grade and subject
    $stmt = $conn->prepare("SELECT student_count FROM class_list WHERE grade = ? AND subject = ?");
    $stmt->bind_param("ss", $selectedGrade, $selectedSubjectName);
    $stmt->execute();
    $stmt->bind_result($totalStudentCount);
    $stmt->fetch();
    $stmt->close();

    // 5. Count fully paid students for current month
    $stmt = $conn->prepare("
        SELECT COUNT(*) 
        FROM classfee cf
        JOIN classfee_subjects cs ON cf.id = cs.classfee_id
        WHERE cf.grade = ? AND cf.months = ? AND cs.subject_name = ? AND cf.status = 'Fully Paid'");
    $stmt->bind_param("sss", $selectedGrade, $selectedMonth, $selectedSubjectName);
    $stmt->execute();
    $stmt->bind_result($paidCount);
    $stmt->fetch();
    $stmt->close();

    $unpaidCount = max(0, $totalStudentCount - $paidCount);

    // 6. Fetch fee per student for the subject
    $stmt = $conn->prepare("SELECT fee FROM subject WHERE subject_name = ? LIMIT 1");
    $stmt->bind_param("s", $selectedSubjectName);
    $stmt->execute();
    $stmt->bind_result($feePerStudent);
    $stmt->fetch();
    $stmt->close();

    // 7. Fetch teacher options for selected grade and subject
    $stmt = $conn->prepare("
        SELECT cl.teacher_name, t.id AS teacher_id
        FROM class_list cl
        LEFT JOIN teachers t ON CONCAT(TRIM(t.first_name), ' ', TRIM(t.last_name)) = cl.teacher_name
        WHERE cl.grade = ? AND cl.subject = ?
        GROUP BY cl.teacher_name");
    $stmt->bind_param("ss", $selectedGrade, $selectedSubjectName);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $name = htmlspecialchars($r['teacher_name']);
        if ($r['teacher_id']) {
            $teacherOptions .= "<option value='{$r['teacher_id']}'>{$name}</option>";
        } else {
            $teacherOptions .= "<option disabled>{$name} (ID not found)</option>";
        }
    }
    $stmt->close();
}

// Handle payroll save form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['savePayroll'])) {
    // Collect and sanitize form inputs
    $grade = $conn->real_escape_string($_POST['grade']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $month = $conn->real_escape_string($_POST['month']);
    $teacherId = intval($_POST['teacherId']);
    $payrollType = $conn->real_escape_string($_POST['payrollType']);
    $fromDate = $conn->real_escape_string($_POST['fromDate']);
    $toDate = $conn->real_escape_string($_POST['toDate']);
    $feePerStudent = floatval($_POST['feePerStudent']);
    $paidStudents = intval($_POST['paidStudents']);
    $unpaidStudents = intval($_POST['unpaidStudents']);
    $lastMonthFee = intval($_POST['lastMonthFee']);

    // Calculate total_fee (optional)
    $totalFee = ($feePerStudent * $paidStudents) + ($feePerStudent * $lastMonthFee);


    // Basic validation
    if ($teacherId <= 0) {
        echo "<script>alert('Please select a valid teacher.');</script>";
    } else {
        // Insert into payroll table including total_fee
        $insertSql = "INSERT INTO payroll 
            (teacher_id, payroll_type, from_date, to_date, grade, subject, fee_per_student, paid_students, unpaid_students, last_month_fee, month, total_fee) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($insertSql);
        if (!$stmt) {
            die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param(
            "isssssdiiisd", 
            $teacherId,       // i
            $payrollType,     // s
            $fromDate,        // s
            $toDate,          // s
            $grade,           // s
            $subject,         // s
            $feePerStudent,   // d
            $paidStudents,    // i
            $unpaidStudents,  // i
            $lastMonthFee,    // i
            $month,           // s (ENUM as string)
            $totalFee         // d
        );

        if ($stmt->execute()) {
            echo "<script>alert('Payroll saved successfully!');</script>";
            // Optional: you may want to redirect or clear POST here to avoid resubmission
        } else {
            echo "<script>alert('Error saving payroll: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Payroll Form</title>
    <style>
        /* Your CSS styles here, omitted for brevity */
        /* ... keep your existing styles ... */
        * {
            margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif;font-size: 24px;
        }
        body {
            display: flex;
            flex-direction: column;
            background: #f4f7fa;
            color: #333;
            min-height: 100vh;
        }
        .sidebar {
            width: 300px;
            background: #003366;
            height: 200vh;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(0,0,0,0.1);
            position: absolute;
            top: 0; left: 0;
        }
        .sidebar h1 {
            font-size: 36px; font-weight: 600; color: #fff; margin-bottom: 30px;
        }
        .nav-link {
            display: flex; align-items: center;
            color: #fff; font-size: 26px; font-weight: 500;
            padding: 12px; border-radius: 6px;
            text-decoration: none; margin-bottom: 8px;
            transition: background 0.3s, color 0.3s;
        }
        .nav-link:hover {
            background: #99ccff; color: #003366;
        }
        .main-content {
            margin-left: 300px;
            padding: 40px;
            width: calc(100% - 300px);
            display: flex; flex-direction: column; gap: 30px;
        }
        h2 {
            color: #003366; margin-bottom: 25px; text-align: left; margin-top: 10px;
        }
        .form-container {
            margin-left: 40px;
            width: calc(100% - 40px);
            padding: 40px;
            display: flex; flex-direction: column; gap: 20px;
            background: white;
            margin-right: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .form-group {
            display: flex; flex-direction: column;
            min-width: 250px;
            width: 100%;
        }
        .form-group label {
            margin-bottom: 8px;
            font-weight: 500;
            color: #003366;
        }
        .form-group input,
        .form-group select {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #cae9f5;
            background: white;
            font-size: 20px;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #003366;
            box-shadow: 0 0 0 2px rgba(0, 51, 102, 0.3);
        }
        .form-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        .form-buttons button {
            padding: 12px 20px;
            background: #003366;
            color: white;
            border: none;
            font-size: 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .form-buttons button:hover {
            background: #0056b3;
        }
        .form-buttons .cancel {
            background: #dc2626;
        }
        .form-buttons .cancel:hover {
            background: #b91c1c;
        }
        .form-buttons .back {
            background: #999;
        }
        .form-buttons .back:hover {
            background: #777;
        }
        .details-container {
            margin-top: 40px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        .details-container h3 {
            color: #003366;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        .details-container table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .details-container table th,
        .details-container table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .details-container table th {
            background-color: #003366;
            color: #fff;
        }
        .details-container table td {
            background-color: #f9f9f9;
        }
        .search-form {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 20px;
        }
        .search-form select {
            padding: 10px;
            font-size: 20px;
            border-radius: 8px;
            border: 1px solid #cae9f5;
            width: 200px;
        }
        .summary-table {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            margin-bottom: 20px;
            background-color: #e6f0ff;
            border: 1px solid #cce0ff;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            color: #003366;
        }
        .summary-cell {
            flex: 1;
        }
        .summary-cell:last-child {
            border-right: none;
        }
        .submit {
            background-color: #003366;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .submit:hover {
            background-color: #0059b3;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h1>📚 Naithalama<br><span style="font-size:22px;">Higher Education Center</span></h1>
    <a href="p-dashbord.php" class="nav-link active">📊 Dashboard</a>
    <div>
        <a href="#" class="nav-link">💸 Registration Fee</a>
        <div style="margin-left:15px; display:flex; flex-direction:column; gap:8px; margin-top:8px;">
            <a href="add-regfee.php" class="nav-link" style="font-size:20px">➕ Add Payment</a>
            <a href="view-regfee.php" class="nav-link" style="font-size:20px">👁 View Payment</a>
        </div>
    </div>
    <div>
        <a href="#" class="nav-link">💰 Class Fee</a>
        <div style="margin-left:15px; display:flex; flex-direction:column; gap:8px; margin-top:8px;">
            <a href="add-classfee.php" class="nav-link" style="font-size:20px">➕ Add Payment</a>
            <a href="view-classfee.php" class="nav-link" style="font-size:20px">👁 View Payment</a>
        </div>
    </div>
      <div>
            <a href="#" class="nav-link">👨‍🏫 <span style="margin-left: 8px;">Teacher</span></a>
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                <a href="generate-teacherpayment.php" class="nav-link" style="font-size: 20px">💵 <span style="margin-left: 8px;">Generate Payment Bill</span></a>
                <a href="view-teacherpayrol.php" class="nav-link" style="font-size: 20px">📑 <span style="margin-left: 8px;">Payment List</span></a>
            </div>
        </div>
        <div>
            <a href="reports.php" class="nav-link">📑 <span style="margin-left: 8px;">Reports</span></a>
        </div>
    <div><a href="settings.php" class="nav-link">⚙ Settings</a></div>
    <a href="logout.php" class="nav-link" style="color:#dc2626;">🚪 Logout</a>
</div>

<div class="main-content">
    <div class="details-container">
        <h3>Search Student Payment Details</h3>
        <form method="POST">
            <div class="search-form">
                <select name="grade" required>
                    <option value="">Select Grade</option>
                    <?php
                    $grades = $conn->query("SELECT DISTINCT grade FROM classfee");
                    while ($row = $grades->fetch_assoc()) {
                        $g = $row['grade'];
                        $sel = ($selectedGrade == $g) ? 'selected' : '';
                        echo "<option value='$g' $sel>$g</option>";
                    }
                    ?>
                </select>

                <select name="subject" required>
                    <option value="">Select Subject</option>
                    <?php
                    $subjects = $conn->query("SELECT DISTINCT subject_name FROM classfee_subjects");
                    while ($row = $subjects->fetch_assoc()) {
                        $s = $row['subject_name'];
                        $sel = ($selectedSubjectName == $s) ? 'selected' : '';
                        echo "<option value='$s' $sel>$s</option>";
                    }
                    ?>
                </select>

                <select name="month" required>
                    <option value="">Select Month</option>
                    <?php
                    $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                    foreach ($months as $m) {
                        $sel = ($selectedMonth == $m) ? 'selected' : '';
                        echo "<option value='$m' $sel>$m</option>";
                    }
                    ?>
                </select>

                <button style="margin-top: 30px; padding: 12px; background: #003366; color: white; border: none; border-radius: 8px;" type="submit" name="filter">Filter</button>
            </div>
        </form>

        <?php if (!empty($selectedGrade) && !empty($selectedSubjectName) && !empty($selectedMonth)): ?>
        <div class="summary-table">
            <div class="summary-cell">Total Students: <?php echo $totalStudentCount; ?></div>
            <div class="summary-cell">Paid Students: <?php echo $paidCount; ?></div>
            <div class="summary-cell">Unpaid Students: <?php echo $unpaidCount; ?></div>
            <div class="summary-cell">Last Month Paid in This Month: <?php echo $previousMonthCount; ?></div>
        </div>

       
        <?php endif; ?>
    </div>

    <div class="form-container">
        <h2>Teacher Payroll Form</h2>
        <form method="POST">
            <input type="hidden" name="grade" value="<?php echo htmlspecialchars($selectedGrade); ?>">
            <input type="hidden" name="subject" value="<?php echo htmlspecialchars($selectedSubjectName); ?>">
            <input type="hidden" name="month" value="<?php echo htmlspecialchars($selectedMonth); ?>">

            <div class="form-group">
                <label for="teacherId">Teacher Name</label>
                <select name="teacherId" id="teacherId" required>
                    <option value="">Select Teacher</option>
                    <?php echo $teacherOptions; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="payrollType">Payroll Type</label>
                <select name="payrollType" id="payrollType" required>
                    <option value="monthly">Monthly</option>
                    <option value="bonus">Bonus</option>
                </select>
            </div>

            <div class="form-group">
                <label for="fromDate">From Date</label>
                <input type="date" id="fromDate" name="fromDate" required>
            </div>

            <div class="form-group">
                <label for="toDate">To Date</label>
                <input type="date" id="toDate" name="toDate" required>
            </div>

            <div class="form-group">
                <label for="feePerStudent">Fee Per Student</label>
                <input type="number" id="feePerStudent" name="feePerStudent" step="0.01" value="<?php echo htmlspecialchars($feePerStudent); ?>" required>
            </div>

            <div class="form-group">
                <label for="paidStudents">Paid Students</label>
                <input type="number" id="paidStudents" name="paidStudents" value="<?php echo htmlspecialchars($paidCount); ?>" required>
            </div>

            <div class="form-group">
                <label for="unpaidStudents">Unpaid Students</label>
                <input type="number" id="unpaidStudents" name="unpaidStudents" value="<?php echo htmlspecialchars($unpaidCount); ?>" required>
            </div>

            <div class="form-group">
                <label for="lastMonthFee">Last Month Fee Paid This Month</label>
                <input type="number" id="lastMonthFee" name="lastMonthFee" value="<?php echo htmlspecialchars($previousMonthCount); ?>" required>
            </div>

            <div class="form-buttons">
                <button type="submit" name="savePayroll" class="submit">Save Payroll</button>
                <button type="reset" class="cancel">Reset</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
