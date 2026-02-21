<?php
include('../db.php');

// Get current selected filters
$grade_filter = $_GET['grade'] ?? '';
$subject_filter = $_GET['subject'] ?? '';

// Fetch grades
$grades_result = $conn->query("SELECT DISTINCT grade_name FROM grades");

// Fetch subjects
$subjects_result = $conn->query("SELECT DISTINCT subject_name FROM subject");

// SQL query with filters
$sql = "SELECT * FROM payroll WHERE 1";

// Check if filters are applied and modify the query accordingly
$conditions = [];
$params = [];

if ($grade_filter != "") {
    $conditions[] = "grade = ?";
    $params[] = $grade_filter;
}

if ($subject_filter != "") {
    $conditions[] = "subject = ?";
    $params[] = $subject_filter;
}

// Append conditions to the SQL query if any
if (count($conditions) > 0) {
    $sql .= " AND " . implode(" AND ", $conditions);
}

// Prepare the statement
$stmt = $conn->prepare($sql);

// Bind parameters if filters are present
if (count($params) > 0) {
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);
}

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch and display data

// Delete logic
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $paymentId = intval($_GET['id']);
    $sql = "DELETE FROM payroll WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $paymentId);
        if ($stmt->execute()) {
            header("Location: view-teacherpayrol.php?success=deleted"); // change 'your-page.php' to this actual file name
            exit();
        } else {
            echo "Error deleting record: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing query: " . $conn->error;
    }
    $conn->close();
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Payment Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <style>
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
            height: 200vh;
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

        .submenu {
            margin-left: 15px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 8px;
        }

        .submenu a {
            font-size: 24px;
            padding-left: 25px;
        }

        .logout {
            color: #dc2626 !important;
        }

        .main-content {
            margin-left: 300px;
            padding: 40px;
            width: calc(1800px- 300px);
        }

        h2 {
            color: #003366;
            margin-bottom: 20px;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 1500px;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #003366;
            color: #fff;
        }

        td {
            background-color: #f9f9f9;
        }

        .status {
            background: green;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: bold;
        }

        .actions i {
            font-size: 24px;
            margin: 0 5px;
            cursor: pointer;
            padding: 6px;
            border-radius: 4px;
        }

        .actions .view {
            background: #007bff;
            color: white;
        }

        .actions .edit {
            background: #17a2b8;
            color: white;
        }

        .actions .delete {
            background: #dc2626;
            color: white;
        }

        .pagination {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination button {
            background: #003366;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        .pagination button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .search-bar {
            text-align: right;
            margin-bottom: 10px;
        }

        .search-bar input {
            padding: 6px;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .filter-container {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            justify-content: flex-end;
        }

        .filter-container input, .filter-container select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

       /* Popup Overlay */
.popup-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7); /* Dark background with some transparency */
    justify-content: center;
    align-items: center;
    z-index: 999;
    transition: all 0.3s ease-in-out;
}

/* Popup Modal */
.popup {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    width: 400px;
    max-width: 90%;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Soft shadow for better visual depth */
    overflow: hidden;
    transform: translateY(-50px);
    opacity: 0;
    animation: fadeInUp 0.4s ease-out forwards;
}

/* Popup Title */
.popup h3 {
    margin-top: 0;
    font-size: 32px;
    color: #333;
    font-weight: 600;
    text-align: center;
    margin-bottom: 20px;
}

/* Popup Close Button */
.popup .close-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    cursor: pointer;
    font-size: 20px;
    color: #aaa;
    background: none;
    border: none;
    transition: color 0.3s;
}

.popup .close-btn:hover {
    color: #333;
}

/* Popup Content */
.popup p {
    font-size: 24px;
    color: #555;
    margin: 8px 0;
}

/* Label Styles */
.popup p strong {
    color: #333;
    font-weight: 600;
}

/* Popup Input & Data */
.popup span {
    color: #444;
    font-weight: 500;
    font-size: 24px;
}

/* Animate Popup Appearance */
@keyframes fadeInUp {
    0% {
        transform: translateY(-50px);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Button Styling */
button {
    padding: 10px 15px;
    background-color: #003366;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 20px;
    margin-top: 20px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #003366;
}

/* Styling the table inside the popup */


/* Add a subtle animation effect when the popup opens */
.popup-overlay.show {
    display: flex;
    opacity: 1;
    transition: opacity 0.3s ease;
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

    <!-- Main Content -->
    <div class="main-content">
    <h2 style="font-size: 32px;">Teacher Payment Details</h2>

    <div class="filter-container">
        <form method="get" action="">
            <select name="grade">
                <option value="">Select Grade</option>
                <?php while ($row = $grades_result->fetch_assoc()): ?>
                    <option value="<?= $row['grade_name']; ?>" <?= $grade_filter == $row['grade_name'] ? 'selected' : ''; ?>>
                        <?= $row['grade_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="subject">
                <option value="">Select Subject</option>
                <?php while ($row = $subjects_result->fetch_assoc()): ?>
                    <option value="<?= $row['subject_name']; ?>" <?= $subject_filter == $row['subject_name'] ? 'selected' : ''; ?>>
                        <?= $row['subject_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit">Filter</button>
        </form>
    </div>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Teacher ID</th>
                    
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Grade</th>
                    <th>Subject</th>
                    
                    <th>Month</th>
                    
                    <th>Total Fee</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr data-id='{$row['id']}' data-teacher-id='{$row['teacher_id']}' data-payroll-type='{$row['payroll_type']}' data-from='{$row['from_date']}' data-to='{$row['to_date']}' data-grade='{$row['grade']}' data-subject='{$row['subject']}' data-fee='{$row['fee_per_student']}' data-paid='{$row['paid_students']}' data-unpaid='{$row['unpaid_students']}' data-last-fee='{$row['last_month_fee']}' data-month='{$row['month']}' data-created-at='{$row['created_at']}' data-total-fee='{$row['total_fee']}'>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['teacher_id'] . "</td>";
                       
                        echo "<td>" . $row['from_date'] . "</td>";
                        echo "<td>" . $row['to_date'] . "</td>";
                        echo "<td>" . $row['grade'] . "</td>";
                        echo "<td>" . $row['subject'] . "</td>";
                      
                        echo "<td>" . $row['month'] . "</td>";
                       
                        echo "<td>Rs. " . number_format($row['total_fee'], 2) . "</td>";
                        echo "<td class='actions'>
                        <i class='fa fa-eye view' title='View'></i>
                        <a href='view-teacherpayrol.php?action=delete&id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this payroll record?');\">
                          <i class='fa fa-trash-alt delete' title='Delete'></i>
                        </a>
                       
                      </td>";
                

                
                    }
                } else {
                    echo "<tr><td colspan='14'>No data found</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <button disabled>&lt; Previous</button>
            <button>Next &gt;</button>
        </div>
    </div>
</div>

<!-- View Popup -->
<div class="popup-overlay" id="popupView" style="display:none;">
    <div class="popup">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <h3>Payroll Details</h3>
        <p><strong>Payment ID:</strong> <span id="pid"></span></p>
        <p><strong>Teacher ID:</strong> <span id="pteacherid"></span></p>
        <p><strong>Payroll Type:</strong> <span id="ppayrolltype"></span></p>
        <p><strong>From:</strong> <span id="pfrom"></span></p>
        <p><strong>To:</strong> <span id="pto"></span></p>
        <p><strong>Grade:</strong> <span id="pgrade"></span></p>
        <p><strong>Subject:</strong> <span id="psubject"></span></p>
        <p><strong>Fee Per Student:</strong> Rs. <span id="pfee"></span></p>
        <p><strong>Paid Students:</strong> <span id="ppaidstudents"></span></p>
        <p><strong>Unpaid Students:</strong> <span id="punpaidstudents"></span></p>
        <p><strong>Last Month Fee:</strong>  <span id="plastmonthfee"></span></p>
        <p><strong>Month:</strong> <span id="pmonth"></span></p>
        <p><strong>Created At:</strong> <span id="pcreatedat"></span></p>
        <p><strong>Total Fee:</strong> Rs. <span id="ptotalfee"></span></p>
    </div>
</div>

<script>
    document.querySelectorAll('.view').forEach(btn => {
        btn.onclick = function () {
            let row = this.closest('tr');
            document.getElementById('pid').innerText = row.getAttribute('data-id');
            document.getElementById('pteacherid').innerText = row.getAttribute('data-teacher-id');
            document.getElementById('ppayrolltype').innerText = row.getAttribute('data-payroll-type');
            document.getElementById('pfrom').innerText = row.getAttribute('data-from');
            document.getElementById('pto').innerText = row.getAttribute('data-to');
            document.getElementById('pgrade').innerText = row.getAttribute('data-grade');
            document.getElementById('psubject').innerText = row.getAttribute('data-subject');
            document.getElementById('pfee').innerText = row.getAttribute('data-fee');
            document.getElementById('ppaidstudents').innerText = row.getAttribute('data-paid');
            document.getElementById('punpaidstudents').innerText = row.getAttribute('data-unpaid');
            document.getElementById('plastmonthfee').innerText = row.getAttribute('data-last-fee');
            document.getElementById('pmonth').innerText = row.getAttribute('data-month');
            document.getElementById('pcreatedat').innerText = row.getAttribute('data-created-at');
            document.getElementById('ptotalfee').innerText = row.getAttribute('data-total-fee');

            document.getElementById('popupView').style.display = 'flex';
        };
    });

    function closePopup() {
        document.getElementById('popupView').style.display = 'none';
    }

    function printPayroll(id) {
    window.open('view-teacherpayrol.php?id=' + id, '_blank');
}


    // Delete functionality
    document.querySelectorAll('.delete').forEach(btn => {
    btn.onclick = function () {
        let paymentId = this.getAttribute('data-id');
        if (!paymentId) {
            alert('No ID found!');
            return;
        }

        if (confirm('Are you sure you want to delete this record?')) {
            fetch('delete_id=' + paymentId)

                .then(response => response.text())
                .then(data => {
                    alert(data); // Show success or error
                    if (data.includes('success')) {
                        this.closest('tr').remove();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Something went wrong. Please try again.');
                });
        }
    };
});


</script>

</body>
</html>
