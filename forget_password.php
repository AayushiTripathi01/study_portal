<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | StudyPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* This matches your screenshot background */
            background: url('assets/images/bg2.jpeg'); /* Make sure this path is correct */
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: white;
            border-radius: 40px;
            padding: 50px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            text-align: center;
        }

        .form-control {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .btn-primary {
            background: #6366f1;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="mb-4">
        <h2 class="fw-bold" style="color: #1e293b;">🎓 Reset Access</h2>
        <p class="text-muted">Enter your details to reclaim your account</p>
    </div>

    <?php
    if (isset($_POST['reset_now'])) {
        $user = mysqli_real_escape_string($conn, $_POST['username']);
        $key = mysqli_real_escape_string($conn, $_POST['secret_key']);
        $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND secret_key='$key'");
        
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE username='$user'");
            echo "<div class='alert alert-success border-0 small py-2'>✨ Success! <a href='login.php'>Login now</a></div>";
        } else {
            echo "<div class='alert alert-danger border-0 small py-2'>❌ Invalid Username or Key</div>";
        }
    }
    ?>

    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="secret_key" class="form-control" placeholder="Secret Key (student123)" required>
        <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
        
        <button type="submit" name="reset_now" class="btn btn-primary w-100 mt-2">Reset Password</button>
        
        <div class="mt-4">
            <a href="login.php" class="text-decoration-none text-muted small">← Back to Home</a>
        </div>
    </form>
</div>

</body>
</html>