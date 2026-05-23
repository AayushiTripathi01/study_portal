<?php
include("config/db.php");

$error = "";

if(isset($_POST['register'])){
    // Using mysqli_real_escape_string to prevent basic SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if(!empty($username) && !empty($email) && !empty($password)){

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $checkEmail = $conn->query("SELECT id FROM users WHERE email='$email'");
        if($checkEmail->num_rows > 0) {
            $error = "This email is already registered!";
        } else {
            $sql = "INSERT INTO users (username, email, password) 
                    VALUES ('$username', '$email', '$hashedPassword')";

            if($conn->query($sql)){
                // Traverse to login after successful registration
                header("Location: login.php?msg=success");
                exit();
            } else {
                $error = "Database Error: " . $conn->error;
            }
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Account | StudyPortal</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            margin: 0;
            height: 100vh;
            /* Restored background with light overlay */
            background: 
                linear-gradient(rgba(241, 245, 249, 0.75), rgba(241, 245, 249, 0.85)),
                url('assets/images/bg2.jpeg') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .register-card {
            background: var(--glass-bg);
            padding: 45px;
            border-radius: 35px;
            backdrop-filter: blur(15px);
            width: 100%;
            max-width: 420px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 50px rgba(0,0,0,0.08);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h3 { font-weight: 800; color: #1e293b; margin-bottom: 30px; }

        .form-control {
            border-radius: 15px;
            padding: 12px 18px;
            border: 1px solid #e2e8f0;
            margin-bottom: 15px;
            background: #fff;
            transition: 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            border-color: var(--primary);
        }

        .btn-register {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 15px;
            width: 100%;
            font-weight: 700;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
            color: white;
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            padding: 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        a { text-decoration: none; color: var(--primary); font-weight: 600; }
        .back-home { color: #94a3b8; font-size: 13px; font-weight: 400; }
    </style>
</head>

<body>

<div class="register-card">
    <h3>📝 Create Account</h3>

    <?php if($error != "") echo "<div class='error-msg'>$error</div>"; ?>

    <form method="POST">
        <div class="text-start">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; margin-left: 5px;">USERNAME</label>
            <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
        </div>

        <div class="text-start">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; margin-left: 5px;">EMAIL ADDRESS</label>
            <input type="email" name="email" class="form-control" placeholder="name@university.edu" required>
        </div>

        <div class="text-start">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; margin-left: 5px;">PASSWORD</label>
            <input type="password" name="password" class="form-control" placeholder="Create a strong password" required>
        </div>

        <button name="register" type="submit" class="btn-register">Start Learning</button>
    </form>

    <p class="mt-4 mb-1" style="font-size: 14px; color: #64748b;">
        Already registered? <a href="login.php">Log In</a>
    </p>

    <a href="index.php" class="back-home">← Back to Home</a>
</div>

</body>
</html>