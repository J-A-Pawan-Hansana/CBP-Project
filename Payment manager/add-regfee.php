<?php
include('../db.php');

$message = '';

// Handle AJAX request to fetch grade
if (isset($_GET['fetch_grade']) && isset($_GET['student_id'])) {
    $student_id = $_GET['student_id'];
    $sql = "SELECT grade FROM students WHERE id = '$student_id'";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        echo trim($row['grade']);
    } else {
        echo '';
    }
    exit;
}


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id     = $_POST['student_id'];
   
    $grade          = $_POST['grade'];
    $total_fee      = $_POST['total_fee'];
    $amount_paid    = $_POST['amount_paid'];
    $balance_due    = $_POST['balance_due'];
    $status         = $_POST['status'];
    $paid_on        = date('Y-m-d'); // Format: Year-Month-Day (e.g., 2025-04-23)

    // Insert into regfee_payment instead of student_payments
    $sql = "
      INSERT INTO `regfee_payment`
        (`student_id`,  `grade`, `total_fee`, `amount_paid`, `balance_due`, `status`, `paid_on`)
      VALUES
        ('$student_id',  '$grade', '$total_fee', '$amount_paid', '$balance_due', '$status', '$paid_on')
    ";

    if ($conn->query($sql) === TRUE) {
        $message = 'Payment details saved successfully!';
    } else {
        $message = 'Error saving payment: ' . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Student Registration Fee</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* Your existing CSS remains unchanged */
    * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
            font-size: 24px;
        }
    body { background:#f4f7fa; color:#333; display:flex; min-height:100vh; }
    .sidebar { width:300px; background:#003366; height:200vh; padding:20px; box-shadow:2px 0 6px rgba(0,0,0,0.1); position:absolute; top:0; left:0; }
    .sidebar h1 { font-size:36px; font-weight:600; color:#fff; margin-bottom:30px; }
    .nav-link { display:flex; align-items:center; color:#fff; font-size:26px; font-weight:500; padding:12px; border-radius:6px; text-decoration:none; margin-bottom:8px; transition:background .3s,color .3s; }
    .nav-link:hover { background:#99ccff; color:#003366; }
    .main-content { margin-left:300px; padding:20px; width:calc(100% - 300px); }
    .form-container { width:100%; max-width:1000px; background:white; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
    .fee-section { display:flex; flex-direction:column; align-items:center; }
    .form-header { font-size:32px; font-weight:600; color:#003366; margin-bottom:40px; text-align:center; }
    .form-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:25px; }
    .form-group { display:flex; flex-direction:column; }
    .form-group label { margin-bottom:8px; font-weight:500; color:#003366; }
    .form-group input, .form-group select { padding:12px; border-radius:8px; border:1px solid #cae9f5; background:#cae9f5; font-size:24px; }
    .form-group input:focus, .form-group select:focus { outline:none; border-color:#003366; box-shadow:0 0 0 2px rgba(0,51,102,0.3); }
    .actions { display:flex; justify-content:flex-end; gap:20px; margin-top:30px; }
    .btn { padding:12px 24px; border:none; border-radius:6px; font-size:20px; cursor:pointer; transition:0.3s; }
    .btn.cancel { background:#003366; color:white; }
    .btn.submit { background:#003366; color:white; }
    .btn.submit:hover, .btn.cancel:hover { background:#002244; }
    h2 { color:#003366; margin-bottom:25px; text-align:left; }
    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgb(0, 0, 0);
      background-color: rgba(0, 0, 0, 0.4);
      padding-top: 60px;
    }
    .modal-content {
      background-color: #fefefe;
      margin: 5% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 80%;
      max-width: 500px;
      text-align: center;
      border-radius: 8px;
    }
    .modal-button {
      background-color: #003366;
      color: white;
      padding: 12px 24px;
      font-size: 20px;
      border-radius: 6px;
      cursor: pointer;
      border: none;
    }
    .modal-button:hover {
      background-color: #002244;
    }
  </style>

  <?php if($message): ?>
  <script>
    // Show modal on page load if message is set
    window.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('successModal');
      modal.style.display = 'block';

      // Close modal when user clicks the close button
      const closeModalButton = document.getElementById('closeModal');
      closeModalButton.onclick = function() {
        modal.style.display = 'none';
      }

      // Close modal if user clicks outside the modal
      window.onclick = function(event) {
        if (event.target == modal) {
          modal.style.display = 'none';
        }
      }
    });
  </script>
  <?php endif; ?>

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
     <h2 style="font-size: 32px;">Student Registration Fee Form</h2>
    <div class="fee-section">
     
      <div class="form-container">
        
        <form method="POST" action="">
          <div class="form-grid">
           <div class="form-group">
    <label>Student ID</label>
    <input type="text" name="student_id" id="student_id" placeholder="Enter Student ID" required
       pattern="^[0-9]+$"
       title="Only numeric digits allowed"
       maxlength="10"
       onblur="fetchGrade()">

</div>

           
           <div class="form-group">
  <label>Grade</label>
  <input type="text" name="grade" id="grade" readonly required placeholder="Auto-filled based on Student ID">
</div>

            <div class="form-group">
              <label>Total Fee</label>
              <input type="number" name="total_fee" id="total-fee" placeholder="Enter Total Fee" required>
            </div>
            <div class="form-group">
              <label>Amount Paid</label>
              <input type="number" name="amount_paid" id="amount-paid" placeholder="Enter Amount Paid" oninput="calculateBalance()" required>
            </div>
            <div class="form-group">
              <label>Balance Due</label>
              <input type="text" id="balance" name="balance_due" readonly>
            </div>
            <div class="form-group">
              <label>Status</label>
              <select name="status" required>
                <option value="Fully Paid">Fully Paid</option>
                <option value="Unpaid">Unpaid</option>
              </select>
            </div>
          </div>
          <div class="actions">
            <button type="reset" class="btn cancel">Cancel</button>
            <button type="submit" class="btn submit">Save Payment Details</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal for Success Message -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <p><?= $message ?></p>
      <button id="closeModal" class="modal-button">Close</button>
    </div>
  </div>

  <script>

    document.getElementById('student_id').addEventListener('input', function () {
    const studentId = this.value.trim();
    if (studentId === '') {
        document.getElementById('grade').value = '';
        return;
    }

    fetch(`<?php echo $_SERVER['PHP_SELF']; ?>?fetch_grade=1&student_id=${studentId}`)
        .then(res => res.text())
        .then(grade => {
            document.getElementById('grade').value = grade || '';
        })
        .catch(err => {
            console.error('Error fetching grade:', err);
        });
});

    function calculateBalance() {
      let total = parseFloat(document.getElementById('total-fee').value) || 0;
      let paid  = parseFloat(document.getElementById('amount-paid').value) || 0;
      document.getElementById('balance').value = (total - paid).toFixed(2);
    }

    


  </script>
</body>
</html>
