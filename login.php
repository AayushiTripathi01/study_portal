<?php
session_start();
include("config/db.php");

$error = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | StudyPortal</title>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --glass: rgba(255, 255, 255, 0.88);
        }

        body {
            margin: 0;
            height: 100vh;
            background: 
                linear-gradient(rgba(241, 245, 249, 0.7), rgba(241, 245, 249, 0.8)),
                url('assets/images/bg2.jpeg') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            background: var(--glass);
            padding: 40px;
            border-radius: 40px; /* Made it a bit rounder for the 'Elite' feel */
            backdrop-filter: blur(15px);
            width: 100%;
            max-width: 400px;
            color: #1e293b;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-control {
            border-radius: 15px;
            padding: 12px 20px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            background: white;
            font-weight: 500;
        }

        .btn-login {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 15px;
            font-weight: 700;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #4f46e5;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
            transform: translateY(-2px);
            color: white;
        }

        .error-msg {
            color: #ef4444;
            font-size: 13px;
            margin-bottom: 15px;
            font-weight: 600;
            background: rgba(239, 68, 68, 0.05);
            padding: 10px;
            border-radius: 10px;
        }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: 13px;
            margin-bottom: 20px;
            color: #64748b;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }
        
        .forgot-link:hover { color: var(--primary); }

        .footer-links { font-size: 14px; color: #64748b; margin-top: 25px; }
        .footer-links a { color: var(--primary); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="fw-bold mb-4">🎓 Login</h3>

    <?php if($error != "") echo "<div class='error-msg'>$error</div>"; ?>

    <form method="POST">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        
        <a href="forget_password.php" class="forgot-link">Forgot Password?</a>
        
        <button type="submit" name="login" class="btn btn-login shadow-sm">Sign In</button>
    </form>

    <div class="footer-links">
        <p class="mb-1">Don't have an account? <a href="register.php">Register</a></p>
        <a href="index.php" style="color: #94a3b8; font-size: 12px; font-weight: 500;">← Back to Home</a>
    </div>
</div>

</body>
</html>