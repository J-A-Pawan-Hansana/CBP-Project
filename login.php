<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];

            // Redirect to role-based dashboards
            switch (strtolower($user['role'])) {
                case 'admin':
                    header("Location:admin/admin.php");
                    break;
                case 'owner':
                    header("Location:owner/o-dashbord.php");
                    break;
                case 'payment manager':
                    header("Location:Payment manager/p-dashbord.php");
                    break;
                default:
                    echo "<script>alert('Unknown user role');</script>";
                    break;
            }
            exit();
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Naithalama</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
        }
        body {
           
            background: #eef4f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            
        }
        .login-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #003366;
            margin-bottom: 25px;
            font-size: 32px;
        }
        label {
            font-weight: 500;
            display: block;
            margin-bottom: 5px;
            color: #003366;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 24px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #003366;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
        }
        .btn:hover {
            background: #065f46;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔐 User Login</h2>
        <form method="post" action="">
            <label for="username">Username</label>
  <input 
  type="text" 
  id="username" 
  name="username" 
  placeholder="Enter your username" 
  required 
  minlength="2" 
  pattern="^(?!\d+$)[A-Za-z0-9_]+$" 
  title="Username must contain at least one letter or underscore; cannot be only numbers"
/>


  <label for="password">Password</label>
  <input 
    type="password" 
    id="password" 
    name="password" 
    placeholder="Enter your password" 
    required 
    minlength="4"
  >

            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</body>
</html>
