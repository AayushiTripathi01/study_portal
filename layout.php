<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
$username = $_SESSION['user'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary: #6366f1; --sidebar-width: 260px; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            background: url('assets/images/bg2.jpeg') no-repeat center center/cover fixed;
            min-height: 100vh;
            color: #1e293b;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: calc(100vh - 40px);
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            position: fixed;
            left: 20px;
            top: 20px;
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            display: flex;
            flex-direction: column;
            padding: 35px 20px;
            z-index: 1000;
        }

        .brand { font-weight: 800; font-size: 22px; color: #4e56d1; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 1px; }

        .nav-link {
            color: #64748b;
            padding: 14px 20px;
            border-radius: 18px;
            margin-bottom: 8px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-link:hover { background: rgba(255, 255, 255, 0.3); }

        .nav-link.active {
            background: #fff;
            color: var(--primary) !important;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .main-content { margin-left: calc(var(--sidebar-width) + 60px); padding: 50px; }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">STUDY<span style="color: #6366f1;">PORTAL</span></div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="dashboard.php">📊 Dashboard</a>
        <a class="nav-link" href="subjects.php">📚 Subjects</a>
        <a class="nav-link" href="tasks.php">✅ Tasks</a>
        <a class="nav-link" href="notes.php">📝 Notes</a>
        <a class="nav-link" href="profile.php">👤 Profile</a>
        <a class="nav-link mt-auto text-danger" href="logout.php">🚪 Logout</a>
    </nav>
</aside>
<div class="main-content">