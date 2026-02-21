<?php
include('../db.php');

// Auto-fill student data AJAX handler
if (isset($_GET['student_id'])) {
    $studentId = $_GET['student_id'];

    $stmt = $conn->prepare("SELECT first_name, last_name, contact, grade FROM students WHERE id = ?");
    $stmt->bind_param("s", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = $result->fetch_assoc();

    header('Content-Type: application/json');
    echo json_encode($data ? $data : (object)[]);
    exit;
}

$subjects = [];
$result = $conn->query("SELECT subject_name, fee FROM subject");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
}

$showSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'];
    $studentName = $_POST['student_name']; // Full name combined
    $phone = $_POST['phone_number'];
    $grade = $_POST['grade'];
    $selectedSubjects = $_POST['subjects'] ?? [];
    $selectedMonth = $_POST['month'] ?? ''; // Single month selection
    $amountPaid = floatval($_POST['amount_paid']);
    $totalFee = 0;

    foreach ($subjects as $subj) {
        if (in_array($subj['subject_name'], $selectedSubjects)) {
            $totalFee += $subj['fee'];
        }
    }

    $balance = $totalFee - $amountPaid;
    $status = $_POST['status'] ?? 'Unpaid';
    $paidOn = $amountPaid > 0 ? date('Y-m-d') : NULL;

    $stmt = $conn->prepare("INSERT INTO classfee (student_id, student_name, contact_number, grade, total_fee, amount_paid, balance_due, status, paid_on, months) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssddssss", $studentId, $studentName, $phone, $grade, $totalFee, $amountPaid, $balance, $status, $paidOn, $selectedMonth);
    $stmt->execute();

    $classfeeId = $conn->insert_id;

    $subjectStmt = $conn->prepare("INSERT INTO classfee_subjects (classfee_id, subject_name) VALUES (?, ?)");
    foreach ($selectedSubjects as $subjectName) {
        $subjectStmt->bind_param("is", $classfeeId, $subjectName);
        $subjectStmt->execute();
    }

    $stmt->close();
    $showSuccess = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Class Fee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
            font-size: 24px;
        }
        body { background: #f4f7fa; color: #333; display: flex; min-height: 100vh; }
        .sidebar {
            width: 300px; background: #003366; height: 200vh; padding: 20px; position: absolute;
        }
        .sidebar h1 {
            font-size: 36px; font-weight: 600; color: #fff; margin-bottom: 30px;
        }
        .nav-link {
            display: flex; align-items: center; color: #fff; font-size: 26px; font-weight: 500;
            padding: 12px; border-radius: 6px; text-decoration: none; margin-bottom: 8px;
        }
        .nav-link:hover { background: #99ccff; color: #003366; }
        .main-content {
            margin-left: 300px; padding: 40px; width: calc(100% - 300px);
        }
        h2 { color: #003366; margin-bottom: 25px; text-align: left; }
        .form-container {
            background: white; padding: 25px; border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); display: grid; gap: 20px; grid-template-columns: 1fr 1fr;
        }
        .form-group { display: flex; flex-direction: column; width: 100%; }
        .form-group label { margin-bottom: 8px; font-weight: 500; color: #003366; }
        .form-group input, .form-group select {
            padding: 12px; border-radius: 8px; border: 1px solid #cae9f5;
            background: #cae9f5; font-size: 20px;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none; border-color: #003366; box-shadow: 0 0 0 2px rgba(0, 51, 102, 0.3);
        }
        .form-container button {
            grid-column: span 2; padding: 12px; background: #003366; color: white;
            border: none; font-size: 20px; border-radius: 8px; cursor: pointer;
        }
        .form-container button:hover { background: #0056b3; }
        .form-container button.cancel { background: #555; }

        .subjects-container { display: flex; flex-direction: column; max-height: 150px; overflow-y: auto; }
        .subjects-container label { margin: 5px 0; }

        .popup {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #d4edda;
            color: #155724;
            padding: 15px 40px 15px 20px;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            font-weight: bold;
            z-index: 9999;
        }
        .popup .close-btn {
            position: absolute;
            top: 8px;
            right: 12px;
            background: none;
            border: none;
            font-size: 20px;
            font-weight: bold;
            color: #155724;
            cursor: pointer;
        }
    </style>
</head>
<body>

<?php if ($showSuccess): ?>
    <div class="popup" id="popupMsg">
        Class fee submitted successfully!
        <button class="close-btn" onclick="document.getElementById('popupMsg').style.display='none'">✖</button>
    </div>
<?php endif; ?>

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
    <h2 style="font-size: 32px;">Student Class Fee Form</h2>
    <form method="POST">
        <div class="form-container">
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" id="student-id" name="student_id" required
                       pattern="^[0-9]+$"
                       title="Only numeric digits allowed"
                       maxlength="10" autocomplete="off">
            </div>

            <div class="form-group">
                <label>Name</label>
                <input type="text" id="student-name" name="student_name" required
                       pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
                       title="Only letters and single spaces allowed"
                       maxlength="50" autocomplete="off">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="phone-number" name="phone_number" required
                       pattern="^[0-9]{10}$"
                       title="Enter a valid 10-digit phone number"
                       maxlength="10" autocomplete="off">
            </div>

            <div class="form-group">
                <label>Grade</label>
                <select id="grade-select" name="grade" required>
                    <option value="" disabled selected>Select Grade</option>
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="Grade <?= $i ?>">Grade <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Subjects</label>
                <div class="subjects-container">
                    <?php foreach ($subjects as $sub): ?>
                        <label><input type="checkbox" name="subjects[]" value="<?= $sub['subject_name'] ?>" onchange="generateFee()"> <?= $sub['subject_name'] ?> </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label>Select Month</label>
                <select name="month" required>
                    <option value="" disabled selected>Select Month</option>
                    <?php 
                        $months = ["January", "February", "March", "April", "May", "June", 
                                   "July", "August", "September", "October", "November", "December"];
                        foreach ($months as $month): ?>
                            <option value="<?= $month ?>"> <?= $month ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Total Fee</label>
                <input type="number" id="total-fee" disabled>
            </div>

            <div class="form-group">
                <label>Amount Paid</label>
                <input type="number" name="amount_paid" id="amount-paid" oninput="updateBalance()" required>
            </div>

            <div class="form-group">
                <label>Balance</label>
                <input type="number" id="balance" disabled>
            </div>

            <div class="form-group">
                <label>Payment Status</label>
                <select name="status" id="payment-status">
                    <option value="Fully Paid">Fully Paid</option>
                   
                    <option value="Unpaid">Unpaid</option>
                </select>
            </div>

            <button type="submit">Submit</button>
            <button type="button" class="cancel" onclick="cancelForm()">Cancel</button>
        </div>
    </form>
</div>

<script>
    const subjectFees = <?php
        $jsArray = [];
        foreach ($subjects as $s) {
            $jsArray[$s['subject_name']] = $s['fee'];
        }
        echo json_encode($jsArray);
    ?>;

    function generateFee() {
        const checkboxes = document.querySelectorAll('input[name="subjects[]"]:checked');
        let total = 0;
        checkboxes.forEach(cb => {
            const fee = subjectFees[cb.value];
            if (fee) total += parseFloat(fee);
        });
        document.getElementById('total-fee').value = total;
        updateBalance();
    }

    function updateBalance() {
        const total = parseFloat(document.getElementById('total-fee').value) || 0;
        const paid = parseFloat(document.getElementById('amount-paid').value) || 0;
        const balance = total - paid;
        document.getElementById('balance').value = balance;

        const status = balance <= 0 ? 'Fully Paid' : (balance < total ? 'Partially Paid' : 'Unpaid');
        document.getElementById('payment-status').value = status;
    }

    function cancelForm() {
        document.querySelectorAll('form input, form select').forEach(e => {
            if (e.type === 'checkbox') e.checked = false;
            else e.value = '';
        });
        generateFee();
    }

    // Auto-fill student info on student ID input
    document.getElementById('student-id').addEventListener('input', function() {
        const studentId = this.value.trim();

        if (studentId.length === 0) {
            document.getElementById('student-name').value = '';
            document.getElementById('phone-number').value = '';
            document.getElementById('grade-select').value = '';
            return;
        }

        fetch(`<?= basename(__FILE__) ?>?student_id=${encodeURIComponent(studentId)}`)
        .then(res => res.json())
        .then(data => {
            if (data && Object.keys(data).length > 0) {
                // Combine first_name and last_name
                const fullName = (data.first_name || '') + (data.last_name ? ' ' + data.last_name : '');
                document.getElementById('student-name').value = fullName.trim();
                document.getElementById('phone-number').value = data.contact || '';
                document.getElementById('grade-select').value = data.grade || '';
            } else {
                document.getElementById('student-name').value = '';
                document.getElementById('phone-number').value = '';
                document.getElementById('grade-select').value = '';
            }
        })
        .catch(() => {
            document.getElementById('student-name').value = '';
            document.getElementById('phone-number').value = '';
            document.getElementById('grade-select').value = '';
        });
    });
</script>
</body>
</html>
