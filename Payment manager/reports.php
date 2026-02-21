<?php
include '../db.php';

if (isset($_POST['generate_report'])) {
    $id = trim($_POST['teacher_id']);
    if (!empty($id)) {
        header("Location: t-report.php?id=" . urlencode($id));
        exit();
    }
}

// Fetch subjects
$subjectsQuery = "SELECT subject_name FROM subject";
$subjectsResult = mysqli_query($conn, $subjectsQuery);

// Fetch grades
$gradesQuery = "SELECT DISTINCT grade_name FROM grades";
$gradesResult = mysqli_query($conn, $gradesQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>School Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        /* [Your original CSS remains unchanged] */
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
        }

        .sidebar {
            width: 300px;
            background: #003366;
            height: 180vh;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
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

        .sidebar h1 span {
            font-size: 26px;
        }

        .content {
            flex: 1;
            padding: 50px;
            overflow: hidden;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h2 {
            color: #003366;
            font-size: 32px;
            font-weight: 600;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            background: #ffffff;
            padding: 32px;
            text-align: center;
            border-radius: 12px;
            border-left: 5px solid #003366;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
            transition: transform 0.2s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .card i {
            font-size: 35px;
            margin-bottom: 15px;
            color: #003366;
        }

        .card h3 {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #003366;
        }

        .card span {
            font-size: 32px;
            font-weight: 700;
            color: #0066cc;
        }

        @media screen and (max-width: 768px) {
            .cards {
                grid-template-columns: 1fr;
            }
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

    <div class="content">
        <div class="header">
            <h2>Generate Reports</h2>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Payment slip </h3>
                <form action="" method="POST" style="margin-top: 15px;">
                    <input type="text" name="teacher_id" placeholder="Enter Teacher ID" required style="padding: 10px; width: 60%; font-size: 20px; border: 1px solid #ccc; border-radius: 4px;">
                    <button type="submit" name="generate_report" style="padding: 10px 20px; background-color: #003366; color: white; font-size: 20px; border: none; border-radius: 4px; margin-left: 10px;">Generate</button>
                </form>
            </div>

            <div class="card">
                <i class="fas fa-file-invoice-dollar"></i>
                <h3> Payment slip for each grade</h3>
                <form action="view-payslipteacher.php" method="GET" style="margin-top: 15px;">
                    <select name="subject"  required style="padding: 10px; width: 60%; font-size: 20px; border: 1px solid #ccc; border-radius: 4px ; margin-bottom: 10px
                    ;">
                        <option value="" disabled selected>Select Subject</option>
                        <?php
                        // Reset pointer and re-run subject query
                        mysqli_data_seek($subjectsResult, 0);
                        while ($subject = mysqli_fetch_assoc($subjectsResult)): ?>
                            <option value="<?php echo htmlspecialchars($subject['subject_name']); ?>">
                                <?php echo htmlspecialchars($subject['subject_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <select name="grade"  required style="padding: 10px; width: 60%; font-size: 20px; border: 1px solid #ccc; border-radius: 4px ;margin-bottom: 10px">
                        <option value="" disabled selected>Select Grade</option>
                        <?php
                        // Reset pointer and re-run grade query
                        mysqli_data_seek($gradesResult, 0);
                        while ($grade = mysqli_fetch_assoc($gradesResult)): ?>
                            <option value="<?php echo htmlspecialchars($grade['grade_name']); ?>">
                                <?php echo htmlspecialchars($grade['grade_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <input type="text" name="teacher_id" placeholder="Enter Teacher ID"  required style="padding: 10px; width: 60%; font-size: 20px; border: 1px solid #ccc; border-radius: 4px;margin-bottom: 10px">

                    <button type="submit" style="padding: 10px; background-color: #003366; color: white; width: 100%; border: none; border-radius: 5px;">
                        Generate Payslip
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
