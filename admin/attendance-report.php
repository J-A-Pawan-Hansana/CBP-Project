<?php
session_start();
require '../db.php';

$students = [];
$week_totals = [
    1 => ['Present' => 0, 'Absent' => 0],
    2 => ['Present' => 0, 'Absent' => 0],
    3 => ['Present' => 0, 'Absent' => 0],
    4 => ['Present' => 0, 'Absent' => 0],
    5 => ['Present' => 0, 'Absent' => 0]
];

if (isset($_GET['grade'], $_GET['subject'], $_GET['year'], $_GET['month'])) {
    $grade = $_GET['grade'];
    $subject = $_GET['subject'];
    $year = (int)$_GET['year'];
    $month = str_pad($_GET['month'], 2, '0', STR_PAD_LEFT); // ensure 2 digits
    $monthName = date('F Y', strtotime("$year-$month-01")); // e.g. "July 2025"

    // Get teacher info
    $teacher_query = "SELECT teacher_name, student_count FROM class_list WHERE grade = '$grade' AND subject = '$subject' LIMIT 1";
    $teacher_result = mysqli_query($conn, $teacher_query);
    $teacher = mysqli_fetch_assoc($teacher_result);
    if (!$teacher) {
        $teacher = ['teacher_name' => 'Unknown', 'student_count' => 0];
    }

    // Fetch attendance filtered by year and month
    $attendance_query = "SELECT student_id, attendance_date, status 
                         FROM attendance 
                         WHERE grade = '$grade' 
                           AND subjects = '$subject' 
                           AND DATE_FORMAT(attendance_date, '%Y-%m') = '$year-$month' 
                         ORDER BY attendance_date";
    $attendance_result = mysqli_query($conn, $attendance_query);

    $attendance_data = [];

    while ($row = mysqli_fetch_assoc($attendance_result)) {
        $student_id = $row['student_id'];
        $day = (int)date('j', strtotime($row['attendance_date']));
        $status = strtolower($row['status']);

        if ($day >= 1 && $day <= 7) {
            $week = 1;
        } elseif ($day >= 8 && $day <= 14) {
            $week = 2;
        } elseif ($day >= 15 && $day <= 21) {
            $week = 3;
        } elseif ($day >= 22 && $day <= 28) {
            $week = 4;
        } else {
            $week = 5;
        }

        if (!isset($attendance_data[$student_id]['name'])) {
            $student_query = "SELECT first_name, last_name FROM students WHERE id = '$student_id' LIMIT 1";
            $student_result = mysqli_query($conn, $student_query);
            if ($student_result && mysqli_num_rows($student_result) > 0) {
                $student_data = mysqli_fetch_assoc($student_result);
                $name = $student_data['first_name'] . ' ' . $student_data['last_name'];
            } else {
                $name = 'Unknown';
            }

            $attendance_data[$student_id] = [
                'name' => $name,
                'weeks' => [1 => 'Absent', 2 => 'Absent', 3 => 'Absent', 4 => 'Absent', 5 => 'Absent'],
                'attended' => 0
            ];
        }

        if ($status === 'present') {
            $attendance_data[$student_id]['weeks'][$week] = 'Present';
        }
    }

    foreach ($attendance_data as $student_id => $data) {
        $attended = 0;

        if (!isset($data['weeks']) || !is_array($data['weeks'])) {
            $data['weeks'] = [1 => 'Absent', 2 => 'Absent', 3 => 'Absent', 4 => 'Absent', 5 => 'Absent'];
        }

        for ($w = 1; $w <= 5; $w++) {
            $status = $data['weeks'][$w] ?? 'Absent';
            if ($status === 'Present') {
                $attended++;
            }
        }

        $data['attended'] = $attended;
        $students[$data['name']] = $data;
    }

    for ($w = 1; $w <= 5; $w++) {
        $present_count = 0;
        foreach ($students as $data) {
            if (($data['weeks'][$w] ?? 'Absent') === 'Present') {
                $present_count++;
            }
        }
        $week_totals[$w]['Present'] = $present_count;
        $week_totals[$w]['Absent'] = max(0, $teacher['student_count'] - $present_count);
    }

} else {
    // If params missing, set defaults or show error
    echo "<p style='color:red; text-align:center;'>Please provide grade, subject, year, and month in the URL.<br>Example: <code>?grade=10&subject=Mathematics&year=2025&month=07</code></p>";
    exit;
}

// Get grade and subject list (if used elsewhere)
$grades_result = mysqli_query($conn, "SELECT grade_name FROM grades");
$subjects_result = mysqli_query($conn, "SELECT subject_name FROM subject");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif;font-size: 24px; }
        body { background: #f4f7fa; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .attendance-slip { background: #fff; width: 900px; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
        .attendance-slip h2 { color: #003366; font-size: 32px; font-weight: 600; margin-bottom: 20px; text-align: center; }
        .details { margin-bottom: 25px; }
        .details p { font-size: 24px; color: #003366; margin-bottom: 10px; }
        .details span { font-weight: 500; }
        .attendance-summary { margin-bottom: 25px; }
        .attendance-summary table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .attendance-summary table th, .attendance-summary table td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        .attendance-summary table th { background-color: #003366; color: white; }
        .attendance-summary table td { background-color: #f9f9f9; text-align: center; }
        .footer { margin-top: 20px; text-align: center; font-size: 18px; color: #aaa; }
        .total-attendance { font-size: 24px; font-weight: bold; color: #003366; margin-top: 20px; text-align: center; }
        .precentage-attendance { font-size: 24px; font-weight: 2px; margin-top: 20px; text-align: right; }
        select, button { margin-right: 10px; padding: 6px 12px; }
        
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
</head>
<body>

    <div class="attendance-slip">
        <h2>Student Attendance Report</h2>
        <?php if (!isset($_GET['grade']) || !isset($_GET['subject'])): ?>
            <p style="color:red; text-align:center;">Please provide grade and subject in the URL. Example: <code>?grade=10&subject=Mathematics</code></p>
        <?php endif; ?>

        <div class="details">
            <p><strong>Teacher Name:</strong> <span><?php echo htmlspecialchars($teacher['teacher_name']); ?></span></p>
            <p><strong>Student Count:</strong> <span><?php echo htmlspecialchars($teacher['student_count']); ?></span></p>
            <p><strong>Grade:</strong> <span><?php echo htmlspecialchars($grade); ?></span></p>
            <p><strong>Subject:</strong> <span><?php echo htmlspecialchars($subject); ?></span></p>
            <p><strong>Month:</strong> <span><?php echo htmlspecialchars($monthName); ?></span></p>

        </div>

        <div class="attendance-summary">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Week 1</th>
                        <th>Week 2</th>
                        <th>Week 3</th>
                        <th>Week 4</th>
                        <th>Week 5</th>
                        <th>Total Present</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $name => $data): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($name); ?></td>
                            <td><?php echo htmlspecialchars($data['weeks'][1] ?? 'Absent'); ?></td>
                            <td><?php echo htmlspecialchars($data['weeks'][2] ?? 'Absent'); ?></td>
                            <td><?php echo htmlspecialchars($data['weeks'][3] ?? 'Absent'); ?></td>
                            <td><?php echo htmlspecialchars($data['weeks'][4] ?? 'Absent'); ?></td>
                            <td><?php echo htmlspecialchars($data['weeks'][5] ?? 'Absent'); ?></td>
                            <td><?php echo htmlspecialchars($data['attended'] ?? 0); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight: bold; background-color: #e0f7fa;">
                        <td>Total Present</td>
                        <td><?php echo htmlspecialchars($week_totals[1]['Present']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[2]['Present']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[3]['Present']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[4]['Present']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[5]['Present']); ?></td>
                        <td>-</td>
                    </tr>
                    <tr style="font-weight: bold; background-color: #ffebee;">
                        <td>Total Absent</td>
                        <td><?php echo htmlspecialchars($week_totals[1]['Absent']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[2]['Absent']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[3]['Absent']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[4]['Absent']); ?></td>
                        <td><?php echo htmlspecialchars($week_totals[5]['Absent']); ?></td>
                        <td>-</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <form method="post" action="">
            <div style="text-align: center; margin-top: 20px;">
                <button type="button" onclick="window.print()">Print Report</button>
                <button type="button" onclick="window.location.href = 'report.php';">Cancel</button>
            </div>
        </form>

        <div class="footer">
            <p>Naithalama Higher Education Center</p>
            <p>Thank you for reviewing the attendance records!</p>
        </div>
    </div>

</body>
</html>
