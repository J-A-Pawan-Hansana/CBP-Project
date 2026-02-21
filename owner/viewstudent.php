<?php
include '../db.php';

// Get subject list for dropdown
$subjects = [];
$subjectResult = mysqli_query($conn, "SELECT subject_name FROM subject");
while ($row = mysqli_fetch_assoc($subjectResult)) {
    $subjects[] = $row['subject_name'];
}

// 1) Delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    // Delete student and associated subjects
    mysqli_query($conn, "DELETE FROM students WHERE id = $delId");
    mysqli_query($conn, "DELETE FROM studentsubject WHERE student_id = $delId");
    header('Location: viewstudent.php');
    exit();
}

if (isset($_POST['updateStudent'])) {
  $id = (int)$_POST['id'];
  $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
  $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $gender = mysqli_real_escape_string($conn, $_POST['gender']);
  $dob = mysqli_real_escape_string($conn, $_POST['dob']);
  $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
  $parent_contact = mysqli_real_escape_string($conn, $_POST['parent_contact']);
  $grade = mysqli_real_escape_string($conn, $_POST['grade']);
  $contact = mysqli_real_escape_string($conn, $_POST['contact']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $subjects = $_POST['subjects'] ?? []; // assumes subject names

  $update = "UPDATE students SET 
      first_name = '$first_name',
      last_name = '$last_name',
      email = '$email',
      gender = '$gender',
      dob = '$dob',
      parent_name = '$parent_name',
      parent_contact = '$parent_contact',
      grade = '$grade',
      contact = '$contact',
      address = '$address'
      WHERE id = $id";

  if (mysqli_query($conn, $update)) {
      // Delete old subjects
      mysqli_query($conn, "DELETE FROM studentsubject WHERE student_id = $id");

      // Insert new subjects with both subject_id and subject_name
      foreach ($subjects as $subjectName) {
          $subjectName = mysqli_real_escape_string($conn, $subjectName);
          $getSubject = mysqli_query($conn, "SELECT subject_id FROM subject WHERE subject_name = '$subjectName'");

          if ($row = mysqli_fetch_assoc($getSubject)) {
              $subjectId = (int)$row['subject_id'];
              mysqli_query($conn, "INSERT INTO studentsubject (student_id, subject_id, subject_name) VALUES ($id, $subjectId, '$subjectName')");
          }
      }

      header("Location: " . $_SERVER['PHP_SELF']);
      exit();
  } else {
      echo "Error updating student: " . mysqli_error($conn);
  }
}


// 3) View/Edit single student
$viewRow = $editRow = null;
if (isset($_GET['view'])) {
    $viewId = (int)$_GET['view'];
    $res = mysqli_query($conn, "
        SELECT s.*, 
               COALESCE(GROUP_CONCAT(ss.subject_name SEPARATOR ', '), 'No Subjects') AS subjects
        FROM students s 
        LEFT JOIN studentsubject ss ON s.id = ss.student_id 
        WHERE s.id = $viewId 
        GROUP BY s.id
    ");
    $viewRow = mysqli_fetch_assoc($res);
}
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $res = mysqli_query($conn, "
        SELECT s.*, 
               COALESCE(GROUP_CONCAT(ss.subject_name SEPARATOR ', '), '') AS subjects
        FROM students s 
        LEFT JOIN studentsubject ss ON s.id = ss.student_id 
        WHERE s.id = $editId 
        GROUP BY s.id
    ");
    $editRow = mysqli_fetch_assoc($res);
}

// 4) Search logic
$searchId      = $_GET['studentId'] ?? '';
$searchGrade   = $_GET['grade']     ?? '';
$searchSubject = $_GET['subject']   ?? '';

$where = [];
if ($searchId !== '')    $where[] = "s.id = '".mysqli_real_escape_string($conn, $searchId)."'";
if ($searchGrade !== '') $where[] = "s.grade = '".mysqli_real_escape_string($conn, $searchGrade)."'";
if ($searchSubject !== '') $where[] = "ss.subject_name = '".mysqli_real_escape_string($conn, $searchSubject)."'";

// Final data query
$query = "SELECT s.id, s.first_name, s.last_name, s.grade,
                 COALESCE(GROUP_CONCAT(ss.subject_name SEPARATOR ', '), 'No Subjects') AS subjects
          FROM students s
          LEFT JOIN studentsubject ss ON s.id = ss.student_id";

if ($where) {
    $query .= " WHERE " . implode(' AND ', $where);
}

$query .= " GROUP BY s.id ORDER BY s.id ASC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching data: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student List</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* Core layout & cards CSS (unchanged) */
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;font-size: 24px;}
    body{background:#f4f7fa;color:#333;display:flex;min-height:100vh;}
    .sidebar{width:300px;background:#003366;height:700vh;padding:20px;position:absolute;top:0;left:0;}
    .sidebar h1{font-size:36px;font-weight:600;color:#fff;margin-bottom:30px;}
    .nav-link{display:flex;align-items:center;color:#fff;font-size:26px;font-weight:500;
             padding:12px;border-radius:6px;text-decoration:none;margin-bottom:8px;transition:.3s;}
    .nav-link:hover{background:#99ccff;color:#003366;}
    .main-content{margin-left:300px;padding:40px;width:calc(100% - 300px);}
    .search-container{background:#fff;padding:15px;border-radius:10px;
      box-shadow:0 4px 10px rgba(0,0,0,0.05);margin-bottom:20px;
      display:flex;gap:15px;align-items:flex-end;justify-content:space-around;}
    .form-group{display:flex;flex-direction:column;}
    .form-group label{font-weight:500;color:#003366;font-size:28px;margin-bottom:3px;}
    .form-group input,.form-group select{padding:8px;border-radius:6px;border:1px solid #cae9f5;
      background:#cae9f5;width:150px;}
    .search-btn{padding:8px 15px;border:none;border-radius:6px;background:#003366;color:#fff;
      cursor:pointer;transition:.3s;}
    .search-btn:hover{background:#002244;}
    .table-container{background:#fff;padding:20px;border-radius:10px;
      box-shadow:0 4px 10px rgba(0,0,0,0.05);}
    h2{color:#003366;margin-bottom:15px;text-align:left;}
    table{width:100%;border-collapse:collapse;margin-top:10px;}
    th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
    th{background:#003366;color:#fff;}
    .action-buttons{display:flex;gap:10px;}
    .btn{padding:6px 12px;border:none;border-radius:6px;font-size:20px;cursor:pointer;transition:.3s;}
    .btn.view{background:#2a9d8f;color:#fff;}
    .btn.update{background:#e9c46a;color:#000;}
    .btn.delete{background:#e63946;color:#fff;}
    .btn:hover{opacity:.8;}

    /* Modal CSS */
   /* Modal Overlay */
.modal {
  display: none;
  position: absolute;
  z-index: 1000;
  top: 0; left: 0;
  width: 100%;
  height: 150vh;
  background: rgba(0, 0, 0, 0.4);
  justify-content: center;
  align-items: center;
  transition: opacity 0.3s ease;
}

.modal.open {
  display: flex;
}

/* Modal Box */
.modal-content {
  background: #ffffff;
  padding: 30px;
  border-radius: 12px;
  width: 95%;
  max-width: 600px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  position: relative;
  animation: fadeIn 0.4s ease;
}

/* Header */
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e0e0e0;
  padding-bottom: 10px;
  margin-bottom: 20px;
}

.modal-header h3 {
  color: #003366;
  font-size: 28px;
  font-weight: 600;
  margin: 0;
}

.close-btn {
  font-size: 26px;
  background: none;
  border: none;
  color: #999;
  cursor: pointer;
  transition: color 0.2s ease;
}

.close-btn:hover {
  color: #e63946;
}

/* Fields */
.modal-content label {
  font-weight: 500;
  color: #003366;
  margin-bottom: 6px;
  display: block;
  font-size: 24px;
}

.modal-content input,
.modal-content select {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 15px;
  border: 1px solid #cae9f5;
  border-radius: 8px;
  background: #f9f9f9;
  font-size: 24px;
  transition: border-color 0.3s ease;
}

.modal-content input:focus,
.modal-content select:focus {
  border-color: #003366;
  outline: none;
}

/* View Info Paragraphs */
.modal-content p {
  font-size: 18px;
  line-height: 1.6;
  margin-bottom: 12px;
  color: #333;
}

/* Modal Footer Buttons */
.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 10px;
}

.modal-actions .btn {
  padding: 8px 16px;
  border-radius: 6px;
  font-size: 20px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  border: none;
}

.modal-actions .btn.cancel {
  background: #ccc;
  color: #333;
}

.modal-actions .btn.cancel:hover {
  background: #b3b3b3;
}

.modal-actions .btn.update {
  background: #0077cc;
  color: #fff;
}

.modal-actions .btn.update:hover {
  background: #005fa3;
}

/* Form Group Styling */
.form-group {
    margin-bottom: 20px;
}

/* Label Styling */
.form-group label {
    font-size: 1.6em;
    font-weight: bold;
    margin-bottom: 10px;
    display: block;
    color: #333;
}

/* Container for Checkboxes in One Row */
.checkbox-container {
    display: flex;
    flex-wrap: nowrap;  /* Prevent wrapping */
    align-items: center; /* Align checkboxes vertically */
    gap: 20px; /* Space between checkboxes */
}

/* Styling the Checkboxes */
.form-group input[type="checkbox"] {
    margin-right: 10px;
    cursor: pointer;
    width: auto;
}

/* Custom Label Styling for Checkboxes */
.form-group label.checkbox-label {
    font-size: 1.6em;
    color: #555;
    display: inline-block;
    cursor: pointer;
    padding-left: 30px;
    position: relative;
}

/* Styling Checkbox on Checked State */
.form-group input[type="checkbox"]:checked + label {
    font-weight: bold;
    color: #4CAF50; /* Green color when checked */
}

/* Hover Effect */
.form-group input[type="checkbox"]:hover + label:before {
    border-color: #4CAF50;
    background-color: #f0f0f0;
}


/* Animation */
@keyframes fadeIn {
  from { transform: translateY(-20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
.update-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.update-form input,
.update-form select,
.update-form textarea {
  padding: 10px;
  font-size: 24px;
  border: 1px solid #ccc;
  border-radius: 6px;
  width: 100%;
  outline: none;
  transition: 0.3s;
}

.update-form input:focus,
.update-form select:focus,
.update-form textarea:focus {
  border-color: #0077cc;
  box-shadow: 0 0 4px rgba(0, 119, 204, 0.4);
}

.form-group {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.update-form .btn.update {
  background-color: #0077cc;
  color: white;
  font-weight: 600;
  padding: 10px 16px;
  border-radius: 6px;
  cursor: pointer;
  border: none;
  transition: 0.3s;
}

.update-form .btn.update:hover {
  background-color: #005fa3;
}

.update-form .btn.cancel {
  background-color: #e0e0e0;
  color: #333;
  font-weight: 600;
  padding: 10px 16px;
  border-radius: 6px;
  cursor: pointer;
  border: none;
  transition: 0.3s;
}

.update-form .btn.cancel:hover {
  background-color: #c5c5c5;
}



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
    <h2 style="font-size: 32px;">View Student Details</h2>

    <!-- Search Form -->
    <form method="GET" action="">
      <div class="search-container">
        <div class="form-group">
  <label>Student ID</label>
  <input 
    type="text" 
    name="studentId" 
    value="<?=htmlspecialchars($searchId)?>" 
    pattern="\d+" 
    title="Please enter numbers only" 
    
  >
</div>

        <div class="form-group">
          <label>Grade</label>
          <select name="grade">
            <option value="">Select</option>
            <?php for($i=1;$i<=12;$i++):
              $g = "Grade $i";
            ?>
              <option value="<?=$g?>" <?=$searchGrade===$g?'selected':''?>><?=$g?></option>
            <?php endfor;?>
          </select>
        </div>
        <div class="form-group">
  <label>Subject</label>
  <select name="subject">
    <option value="">Select</option>
    <?php foreach($subjects as $sub): ?>
      <option value="<?= htmlspecialchars($sub) ?>" <?= $searchSubject === $sub ? 'selected' : '' ?>>
        <?= htmlspecialchars($sub) ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>
<button type="submit" class="search-btn">🔍 Search</button>
</form>

</div>  

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Name</th><th>Grade</th><th>Subjects</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result)): while($r=mysqli_fetch_assoc($result)):
            $full = $r['first_name'].' '.$r['last_name'];
          ?>
          <tr>
    <td><?=$r['id']?></td>
    <td><?=htmlspecialchars($r['first_name'] . ' ' . $r['last_name'])?></td> <!-- Combine first and last name -->
    <td><?=htmlspecialchars($r['grade'])?></td>
    <td><?=htmlspecialchars($r['subjects'])?></td> <!-- Display subjects from database -->
    <td class="action-buttons">
        <button class="btn view" onclick="openModal('view',<?=$r['id']?>)">👁 View</button>
        <button class="btn update" onclick="openModal('edit',<?=$r['id']?>)">✏ Update</button>
        <a href="?delete=<?=$r['id']?>" onclick="return confirm('Delete?')" class="btn delete">🗑</a>
    </td>
</tr>

          <?php endwhile; else: ?>
          <tr><td colspan="5">No results found</td></tr>
          <?php endif;?>
        </tbody>
      </table>
    </div>
  

  <!-- View Modal -->
  <?php if($viewRow): ?>
  <div id="modal-view" class="modal open">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Student #<?=$viewRow['id']?></h3>
       
      </div>
      <?php
        $f = $viewRow;
      ?>
      <p><strong>First Name:</strong> <?=htmlspecialchars($f['first_name'])?></p>
      <p><strong>Last Name:</strong> <?=htmlspecialchars($f['last_name'])?></p>
      <p><strong>Email:</strong> <?=htmlspecialchars($f['email'])?></p>
      <p><strong>Gender:</strong> <?=$f['gender']?></p>
      <p><strong>DOB:</strong> <?=$f['dob']?></p>
      <p><strong>Parent Name:</strong> <?=htmlspecialchars($f['parent_name'])?></p>
      <p><strong>Parent Contact:</strong> <?=htmlspecialchars($f['parent_contact'])?></p>
      <p><strong>Grade:</strong> <?=htmlspecialchars($f['grade'])?></p>
      <p><strong>Contact:</strong> <?=htmlspecialchars($f['contact'])?></p>
      <p><strong>Address:</strong> <?=htmlspecialchars($f['address'])?></p>
      <p><strong>Subjects:</strong> <?=htmlspecialchars($f['subjects'])?></p>
      <p><strong>Registered:</strong> <?=$f['created_at']?></p>

      <div style="display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn cancel" onclick="closeModal('view')">Cancel</button>
          
        </div>
    </div>

  
  </div>
  <?php endif; ?>
<!-- Edit Modal -->
<?php if ($editRow): ?>
<div id="modal-edit" class="modal open">
    <div class="modal-content">
        <div class="form-header">
            <h3>Edit Student #<?= $editRow['id'] ?></h3>
        </div>
        <form method="POST" action="" class="update-form">
            <input type="hidden" name="id" value="<?= $editRow['id'] ?>">
            <?php $e = $editRow; ?>

            <div class="form-group">
                <input type="text" name="first_name" placeholder="First Name" value="<?= htmlspecialchars($e['first_name']) ?>" 
                    required
       pattern="^[A-Za-z]+(?: [A-Za-z]+)*$"
       title="Only letters and single spaces allowed between words"> maxlength="30">
                <input type="text" name="last_name" placeholder="Last Name" value="<?= htmlspecialchars($e['last_name']) ?>" 
                    required pattern="[A-Za-z]+" title="Only letters allowed" maxlength="30">
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($e['email']) ?>" 
                    required title="Enter a valid email address">
                <select name="gender" required>
                    <option value="">Gender</option>
                    <option value="Male" <?= $e['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $e['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>

            <div class="form-group">
                <input type="date" name="dob" value="<?= $e['dob'] ?>" 
                    required max="<?= date('Y-m-d', strtotime('-5 years')) ?>" title="Must be at least 5 years old">
               <input type="text" name="grade" placeholder="Grade" 
    value="<?= htmlspecialchars($e['grade']) ?>" 
    required pattern="Grade\s?(?:[1-9]|1[0-2])" 
    title="Enter 'Grade 1' to 'Grade 12'">

            </div>

            <div class="form-group">
                <input type="text" name="parent_name" placeholder="Parent Name" value="<?= htmlspecialchars($e['parent_name']) ?>" 
                    required pattern="[A-Za-z ]+" title="Only letters and spaces allowed" maxlength="50">
                <input type="tel" name="parent_contact" placeholder="Parent Contact" value="<?= htmlspecialchars($e['parent_contact']) ?>" 
                    required pattern="[0-9]{10}" title="Enter a 10-digit number">
            </div>

            <div class="form-group">
                <input type="tel" name="contact" placeholder="Contact" value="<?= htmlspecialchars($e['contact']) ?>" 
                    required pattern="[0-9]{10}" title="Enter a 10-digit number">
                <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($e['address']) ?>" 
                    required minlength="5" maxlength="100" title="Enter full address (5–100 characters)">
            </div>

            <div class="form-group">
                <label>Subjects</label>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <?php
                        $selectedSubjects = explode(',', $e['subjects']);
                        foreach ($subjects as $subject):
                            $checked = in_array($subject, $selectedSubjects) ? 'checked' : '';
                    ?>
                        <label>
                            <input type="checkbox" name="subjects[]" value="<?= htmlspecialchars($subject) ?>" <?= $checked ?>> 
                            <?= htmlspecialchars($subject) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn cancel" onclick="closeModal('edit')">Cancel</button>
                <button type="submit" name="updateStudent" class="btn update">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>


      


  <script>
    function closeModal(which){
      document.getElementById('modal-'+which).classList.remove('open');
      history.replaceState({}, '', 'viewstudent.php');
    }
    function openModal(which,id){
      // reload page with param to open correct modal
      window.location.search = which+'='+id;
    }
  </script>
</body>
</html>
