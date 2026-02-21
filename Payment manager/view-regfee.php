<?php
include('../db.php');

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM regfee_payment WHERE id = '$delete_id'";
    if ($conn->query($delete_sql) === TRUE) {
        $message = 'Payment record deleted successfully.';
    } else {
        $message = 'Error deleting payment: ' . $conn->error;
    }
}

// Handle form search
$studentId = isset($_GET['student_id']) ? $_GET['student_id'] : '';
$grade = isset($_GET['grade']) ? $_GET['grade'] : '';

$sql = "SELECT r.*, CONCAT(s.first_name, ' ', s.last_name) AS student_name 
        FROM regfee_payment r 
        LEFT JOIN students s ON r.student_id = s.id 
        WHERE 1";

if ($studentId !== '') {
    $sql .= " AND r.student_id LIKE '%$studentId%'";
}
if ($grade !== '') {
    $sql .= " AND r.grade = '$grade'";
}
$result = $conn->query($sql);

$students = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration Fee</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family:'Roboto',sans-serif; font-size: 24px; }
        body { background: #f4f7fa; color: #333; display: flex; min-height: 100vh; }
        .sidebar { width: 300px; background: #003366; height: 200vh; padding: 20px; position: absolute; top: 0; left: 0; }
        .sidebar h1 { font-size: 36px; font-weight: 600; color: #fff; margin-bottom: 30px; }
        .nav-link { display: flex; align-items: center; color: #fff; font-size: 26px; font-weight: 500; padding: 12px; border-radius: 6px; text-decoration: none; margin-bottom: 8px; transition: background 0.3s; }
        .nav-link:hover { background: #99ccff; color: #003366; }
        .main-content { margin-left: 300px; padding: 40px; width: calc(1500 - 300px); }
        h2 { color: #003366; margin-bottom: 25px; }
        .input-container { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; justify-content: space-around; }
        .form-group { display: flex; flex-direction: column; width: 250px; }
        .form-group label { margin-bottom: 8px; font-weight: 500; color: #003366; }
        .form-group input, .form-group select { padding: 12px; border-radius: 8px; border: 1px solid #cae9f5; background: #cae9f5; font-size: 20px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #003366; box-shadow: 0 0 0 2px rgba(0, 51, 102, 0.3); }
        table {
            width: 1500px;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #003366;
            color: white;
        }
        .action-buttons button, .action-buttons a { margin-left: 10px; padding: 8px 12px; font-size: 20px; cursor: pointer; border-radius: 6px; border: none; text-decoration: none; }
        .action-buttons .view { background-color: #003366; color: white; }
        .action-buttons .print { background-color: #003366; color: white; }
        .action-buttons .delete { background-color: #dc2626; color: white; }
        .modal { display: none; position: fixed; z-index: 999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); }
        .modal-content { background-color: #fff; margin: 10% auto; padding: 30px; border-radius: 10px; width: 80%; max-width: 500px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); text-align: left; position: relative; }
        .modal-content h3{color: #003366;text-align: center;padding: 5px;}
        .modal-footer { margin-top: 20px; text-align: right; }
        .modal-button { background-color: #003366; color: white; padding: 10px 20px; border-radius: 6px; cursor: pointer; border: none; }
        .modal-button:hover { background-color: #002244; }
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
    <h2 style="font-size: 32px;">Student Registration Fee Table</h2>
    <form method="GET" class="input-container">
        <div class="form-group">
            <label>Student ID</label>
            <input type="text" name="student_id" placeholder="Enter Student ID" value="<?php echo htmlspecialchars($studentId); ?>">
        </div>
        <div class="form-group">
            <label>Grade</label>
            <select name="grade">
                <option value="">Select Grade</option>
                <?php
                $grades = ['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6','Grade 7','Grade 8','Grade 9','Grade 10','Grade 11','Grade 12'];
                foreach ($grades as $g) {
                    $selected = ($grade == $g) ? 'selected' : '';
                    echo "<option $selected>$g</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <button type="submit" style="margin-top: 30px; padding: 12px; background: #003366; color: white; border: none; border-radius: 8px;">Search</button>
        </div>
    </form>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    
                    <th>Grade</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Paid On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($students)) {
    foreach ($students as $student) {
        echo "<tr>";
        echo "<td>{$student['student_id']}</td>";
        echo "<td>{$student['student_name']}</td>";
        echo "<td>{$student['grade']}</td>";
        echo "<td>{$student['total_fee']}</td>";
        echo "<td>{$student['status']}</td>";
        echo "<td>{$student['paid_on']}</td>";
        echo "<td class='action-buttons'>
            <button class='view' onclick='viewDetails(" . json_encode($student) . ")'>View</button>
            <a href='?delete_id={$student['id']}' class='delete'>Delete</a>
            
            <a href='javascript:void(0);' onclick='openAndPrint(\"r-slip.php?id={$student['id']}\")' class='print'>Print</a>
        </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No records found.</td></tr>";
} ?>

            </tbody>
        </table>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <h3>Student Payment Details</h3>
        <p><strong>Student ID:</strong> <span id="modalStudentId"></span></p>
        <p><strong>Name:</strong> <span id="modalName"></span></p>
       
        <p><strong>Grade:</strong> <span id="modalGrade"></span></p>
        <p><strong>Total Fee:</strong> <span id="modalTotal"></span></p>
        <p><strong>Amount Paid:</strong> <span id="modalPaid"></span></p>
        <p><strong>Balance Due:</strong> <span id="modalBalance"></span></p>
        <p><strong>Status:</strong> <span id="modalStatus"></span></p>
        <p><strong>Paid On:</strong> <span id="modalPaidOn"></span></p>
        <div class="modal-footer">
            <button class="modal-button" onclick="closeViewModal()">Close</button>
        </div>
    </div>
</div>

<?php if (isset($message)): ?>
    <div id="successModal" class="modal" style="display:block;">
        <div class="modal-content">
            <p><?= $message ?></p>
            <div class="modal-footer">
                <button class="modal-button" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    function viewDetails(student) {
        document.getElementById('modalStudentId').textContent = student.student_id;
        document.getElementById('modalName').textContent = student.student_name;
        
        document.getElementById('modalGrade').textContent = student.grade;
        document.getElementById('modalTotal').textContent = student.total_fee;
        document.getElementById('modalPaid').textContent = student.amount_paid;
        document.getElementById('modalBalance').textContent = student.balance_due;
        document.getElementById('modalStatus').textContent = student.status;
        document.getElementById('modalPaidOn').textContent = student.paid_on;
        document.getElementById('viewModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('successModal').style.display = 'none';
    }

    function closeViewModal() {
        document.getElementById('viewModal').style.display = 'none';
    }

    function openAndPrint(url) {
    var printWindow = window.open(url, '_blank');
    printWindow.focus();
    printWindow.onload = function () {
        printWindow.print();
    };
}
</script>
</body>
</html>
