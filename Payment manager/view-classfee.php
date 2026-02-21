<?php
include('../db.php');

// Increase group_concat_max_len to avoid truncation
$conn->query("SET SESSION group_concat_max_len = 1000000");

// Get unique subjects for the filter
$subjectQuery = "SELECT DISTINCT subject_name FROM classfee_subjects";
$subjectResult = $conn->query($subjectQuery);
$subjectList = [];
while ($row = $subjectResult->fetch_assoc()) {
    $subjectList[] = $row['subject_name'];
}

// Get unique grades for the filter
$gradeQuery = "SELECT DISTINCT grade FROM classfee ORDER BY grade";
$gradeResult = $conn->query($gradeQuery);
$grades = [];
while ($row = $gradeResult->fetch_assoc()) {
    $grades[] = $row['grade'];
}

// Get search filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$grade = isset($_GET['grade']) ? $_GET['grade'] : '';
$subject = isset($_GET['subject']) ? $_GET['subject'] : '';

// Main query with filters
$sql = "SELECT cf.id, cf.student_id, cf.grade, cf.total_fee, cf.amount_paid, 
               cf.balance_due, cf.paid_on, cf.status, 
               cf.months AS month
, 
               GROUP_CONCAT(DISTINCT cs.subject_name ORDER BY cs.subject_name ASC SEPARATOR ', ') AS subjects, 
               CONCAT(COALESCE(s.first_name, ''), ' ', COALESCE(s.last_name, '')) AS full_name
        FROM classfee cf 
        LEFT JOIN classfee_subjects cs ON cf.id = cs.classfee_id 
        LEFT JOIN students s ON cf.student_id = s.id
        WHERE 1=1";

$params = [];
if ($search !== '') {
    $sql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR cf.student_id LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($grade !== '') {
    $sql .= " AND cf.grade = ?";
    $params[] = $grade;
}
if ($subject !== '') {
    $sql .= " AND cs.subject_name = ?";
    $params[] = $subject;
}

$sql .= " GROUP BY cf.id ORDER BY cf.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];

    // Prepare and execute delete query
    $deleteStmt = $conn->prepare("DELETE FROM classfee WHERE id = ?");
    $deleteStmt->bind_param("i", $delete_id);
    $deleteStmt->execute();

    // Redirect after deletion to prevent form resubmission
    header("Location: view-classfee.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Class Fee</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif;font-size: 24px; }
        body { background: #f4f7fa; color: #333; display: flex; min-height: 100vh; }

        .sidebar {
            width: 300px;
            background: #003366;
            height: 200vh;
            padding: 20px;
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
        }

        .nav-link:hover { background: #99ccff; color: #003366; }

        .container {
            margin-left: 300px;
            padding: 40px;
            width: calc(1800px - 300px);
        }

        h2 {
            color: #003366;
            margin-bottom: 25px;
            text-align: left;
        }

        form {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            justify-content: space-between;
        }

        input[type="text"], select {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #cae9f5;
            width: 100%;
        }

        button {
            padding: 12px 6px;
            background: #003366;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .view-btn{
            padding: 12px 20px;
            background: #003366;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;

        }
        
        button:hover {
            background-color: #002244;
        }

        table {
            width: 1400px;
            border-collapse: collapse;
            
        }

        th, td {
            
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #003366;
            color: white;
        }

        .action-btns a {
            text-decoration: none;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .action-btns a:hover{
            background: #003366;
        }

        .view-btn {
            background: #003366;
        }

        .delete-btn {
            background: #ef4444;
        }

        .modal {
    display: none; /* Hidden by default */
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.6); /* dark background */
    backdrop-filter: blur(3px);
}

.modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 30px;
    border-radius: 12px;
    width: 500px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    animation: fadeIn 0.4s ease;
    color: #333;
}

.close {
    color: #aaa;
    float: right;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.2s;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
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

<div class="container">
    <h2 style="font-size: 32px;">Student Class Fee</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Search by Name or ID" value="<?= htmlspecialchars($search) ?>">
        <select name="grade">
            <option value="">Select Grade</option>
            <?php foreach ($grades as $g): ?>
                <option value="<?= $g ?>" <?= $grade == $g ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
        </select>
        <select name="subject">
            <option value="">All Subjects</option>
            <?php foreach ($subjectList as $sub): ?>
                <option value="<?= $sub ?>" <?= $subject == $sub ? 'selected' : '' ?>><?= $sub ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
    </form>

     <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Grade</th>
            <th>Subjects</th>
            <th>Fee Amount</th>
            <th>Status</th>
            <th>Month</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['student_id'] ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= $row['grade'] ?></td>
                    <td><?= $row['subjects'] ?></td>
                    <td><?= $row['total_fee'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['month'] ?></td>
                    <td class="action-btns">
                        <!-- View Button -->
                        <button class="view-btn" onclick="openModal(<?= $row['id'] ?>, '<?= addslashes($row['full_name']) ?>', '<?= addslashes($row['subjects']) ?>', '<?= addslashes($row['total_fee']) ?>', '<?= addslashes($row['status']) ?>', '<?= addslashes($row['amount_paid']) ?>', '<?= addslashes($row['balance_due']) ?>', '<?= addslashes($row['paid_on']) ?>', '<?= addslashes($row['month']) ?>')">View</button>

                        <!-- Delete Form -->
                        <form action="view-classfee.php" method="POST" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="delete-btn" onclick="return confirm('Are you sure to delete this record?');">Delete</button>
                        </form>
                        <button class="print-btn" onclick="printSlip(<?php echo $row['id']; ?>)">🖨️ Print Slip</button>

                        
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No records found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal View -->
<!-- Modal View -->
<div id="modalView" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Payment Details</h3>
        <p><strong>Name:</strong> <span id="modalName"></span></p>
        <p><strong>Subjects:</strong> <span id="modalSubjects"></span></p>
        <p><strong>Total Fee:</strong> <span id="modalFee"></span></p>
        <p><strong>Status:</strong> <span id="modalStatus"></span></p>
        <p><strong>Amount Paid:</strong> <span id="modalAmountPaid"></span></p>
        <p><strong>Balance:</strong> <span id="modalBalance"></span></p>
        <p><strong>Paid On:</strong> <span id="modalPaidOn"></span></p>
        <p><strong>Month:</strong> <span id="modalMonth"></span></p> <!-- Added Month here -->
    </div>
</div>

<script>
    // Open modal
    function openModal(id, name, subjects, fee, status, amountPaid, balance, paidOn, month) {
        document.getElementById('modalName').textContent = name;
        document.getElementById('modalSubjects').textContent = subjects;
        document.getElementById('modalFee').textContent = fee;
        document.getElementById('modalStatus').textContent = status;
        document.getElementById('modalAmountPaid').textContent = amountPaid;
        document.getElementById('modalBalance').textContent = balance;
        document.getElementById('modalPaidOn').textContent = paidOn;
        document.getElementById('modalMonth').textContent = month; // Added Month to modal
        document.getElementById('modalView').style.display = 'block';
    }

    // Close modal
    function closeModal() {
        document.getElementById('modalView').style.display = 'none';
    }

    function printSlip(classfeeId) {
        window.open('slip.php?id=' + classfeeId, '_blank');
    }

</script>




</body>
</html>
