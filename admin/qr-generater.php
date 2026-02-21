<?php
session_start();
// Include the database connection
require '../db.php';

include('phpqrcode/qrlib.php'); // Ensure the correct path to the library

// Assuming you have a student ID passed in the URL or form
if (isset($_GET['student_id'])) {
    $student_id = $_GET['student_id']; // Get the student ID from the URL parameter

    // Generate QR code containing only the student ID
    $qrData = "http://192.168.218.139/IMS/admin/view_qr.php?student_id=" . $student_id;
    $filename = "qrcodes/$student_id.png"; // Path to save QR code image

    // Create the 'qrcodes' directory if it doesn't exist
    if (!file_exists('qrcodes')) {
        mkdir('qrcodes', 0777, true);
    }

    // Generate and save the QR code image
    QRcode::png($qrData, $filename);

    // Optionally, store QR code info in the database (if needed)
    $stmt = $conn->prepare("INSERT INTO student_qr (student_id, qr_code_path) VALUES (?, ?)");
    $stmt->bind_param("ss", $student_id, $filename);
    $stmt->execute();

} else {
    echo "Student ID not provided.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student QR Code Generator</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        /* Your existing CSS styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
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
            height: 180vh;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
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
            transition: background 0.3s, color 0.3s;
        }

        .nav-link:hover {
            background: #99ccff;
            color: #003366;
        }

       

        .sidebar h1 span {
            font-size: 26px;
        }

      

        .main-content {
            margin-left: 300px;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
            text-align: center;
        }


        h2 {
            color: #003366;
            margin-bottom: 25px;
            font-size: 32px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            width: 100%;
        }

        label {
            font-size: 24px;
            color: #003366;
            margin-bottom: 8px;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            font-size: 20px;
            border: 2px solid #003366;
            border-radius: 6px;
            margin-top: 8px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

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


<div class="sidebar">
        <h1>📚 Naithalama <br> <span style="font-size: 22px;">Higher Education Center</span></h1>
        <a href="admin.php" class="nav-link active">📊 <span style="margin-left: 8px;">Dashboard</span></a>

        <div>
            <a href="#" class="nav-link">📌 <span style="margin-left: 8px;">QR</span></a>
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                <a href="qr-generater.php" class="nav-link" style="font-size: 20px">🔄 <span style="margin-left: 8px;">Generate QR</span></a>
                <a href="update-qr.php" class="nav-link" style="font-size: 20px">➕ <span style="margin-left: 8px;">Update QR</span></a>
            </div>
        </div>
        <div>
    <a href="attendance.php" class="nav-link">📝 <span style="margin-left: 8px;">Attendance</span></a>
</div>

        <div>
            <a href="timetable.php" class="nav-link">📅 <span style="margin-left: 8px;">Time Table</span></a>
        </div>

        <div>
            <a href="classlist.php" class="nav-link">🏫 <span style="margin-left: 8px;">Class List</span></a>
        </div>

        <div>
            <a href="update-webpage.php" class="nav-link">📚 <span style="margin-left: 8px;">Web Page Maintain</span></a>
        </div>

        <div>
    <a href="classfee-update.php" class="nav-link">💰 <span style="margin-left: 8px;">Update Class Fee</span></a>
</div>


        <div>
            <a href="report.php" class="nav-link">📑 <span style="margin-left: 8px;">Reports</span></a>
        </div>

        <div>
            <a href="#" class="nav-link">👥 <span style="margin-left: 8px;">Users</span></a>
            <div style="margin-left: 15px; display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                <a href="add-users.php" class="nav-link" style="font-size: 20px">🔄 <span style="margin-left: 8px;">Add User</span></a>
                <a href="view_users.php" class="nav-link" style="font-size: 20px">👁 <span style="margin-left: 8px;">View User</span></a>
            </div>
        </div>

        <div>
            <a href="settings.php" class="nav-link">⚙ <span style="margin-left: 8px;">Settings</span></a>
        </div>

        <a href="logout.php" class="nav-link" style="color: #dc2626;">🚪 <span style="margin-left: 8px;">Logout</span></a>
    </div>

<div class="main-content">
    <div class="container">
        <h2>Student QR Code Generator</h2>

        <form method="get" action="qr-generater.php" id="qr-form">
           <div class="form-group">
    <label for="student_id">Enter Student ID:</label>
    <input type="text" id="student_id" name="student_id" required
           pattern="^[0-9]+$"
           title="Only numbers allowed for Student ID"
           maxlength="10">
    <input type="submit" value="Generate QR">
</div>

        </form>

        <div id="qr-code">
            <!-- QR Code will be shown here after generation -->
        </div>

        <button type="button" id="download-btn" onclick="downloadQR()" style="display:none;">Download QR Code</button>
        <button type="button" id="print-btn" onclick="printQR()" style="display:none;">Print QR Code</button>
        <button type="button" id="clear-btn" onclick="clearPage()" style="background: #ffc107;">Clear</button>

    </div>
</div>

<script>
// Function to download the QR code image
function downloadQR() {
    var qrCodeElement = document.querySelector("#qr-code img");
    if (qrCodeElement) {
        var qrImageUrl = qrCodeElement.src;
        var link = document.createElement("a");
        link.href = qrImageUrl;
        link.download = "student_qr_code.png"; // Set the file name
        link.click();
    } else {
        alert("Please generate a QR code first.");
    }
}

// Function to print the QR code
function printQR() {
    var qrCodeElement = document.querySelector("#qr-code img");
    if (qrCodeElement) {
        var printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print QR Code</title></head><body>');
        printWindow.document.write('<img src="' + qrCodeElement.src + '" />');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    } else {
        alert("Please generate a QR code first.");
    }
}

function clearPage() {
        window.location.href = 'qr-generater.php'; // Reload the qr-generater.php page
    }

// Display the QR code after it's generated
<?php if ($student_id): ?>
    document.getElementById("qr-code").innerHTML = '<img src="<?php echo $filename; ?>" alt="QR Code" />';
    document.getElementById("download-btn").style.display = 'inline-block';
    document.getElementById("print-btn").style.display = 'inline-block';
<?php endif; ?>
</script>

</body>
</html>
