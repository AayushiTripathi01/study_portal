<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Study Portal | Elevate Your Learning</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1; 
            --accent: #f59e0b;  
            --glass-bg: rgba(255, 255, 255, 0.75);
            --soft-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Hero with a cleaner, lighter overlay */
        .hero {
            height: 90vh;
            background: 
                linear-gradient(135deg, rgba(255, 255, 255, 0.8), rgba(241, 245, 249, 0.4)),
                url('assets/images/bg2.jpeg') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
        }

        /* Milky Glass Effect */
        .glass {
            background: var(--glass-bg);
            padding: 60px;
            border-radius: 40px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: var(--soft-shadow);
            max-width: 800px;
            animation: slideUp 1s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Navbar - Light & Floated */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 22px;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        /* Buttons - Rounded & Soft */
        .btn-custom {
            border-radius: 14px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary-custom:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        /* Feature Cards - Bubbly Look */
        .feature-card {
            border: none;
            border-radius: 30px;
            background: white;
            transition: 0.4s;
            box-shadow: var(--soft-shadow);
            padding: 40px !important;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 20px;
            display: inline-block;
        }

        h1 { font-weight: 800; color: #0f172a; }
        .lead { color: #475569; }
        
        /* Smooth Scrolling */
        html { scroll-behavior: smooth; }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            🎓 StudyPortal
        </a>
        <div class="d-flex">
            <a href="login.php" class="btn text-dark me-2 font-weight-bold">Sign In</a>
            <a href="register.php" class="btn btn-primary-custom btn-custom">Join Now</a>
        </div>
    </div>
</nav>

<div class="hero">
    <div class="glass">
        <span class="badge rounded-pill bg-indigo-100 text-indigo-700 mb-3" style="background: #e0e7ff; color: #4338ca; padding: 8px 16px;">New: AI Study Planner</span>
        <h1>Master Your Education <br><span style="color: var(--primary)">With Ease.</span></h1>
        <p class="lead mt-3">
            Your all-in-one digital companion for notes, tasks, and tracking. Designed by students, for students.
        </p>
        <a href="#features" class="btn btn-primary-custom btn-custom btn-lg mt-3">Explore Features</a>
    </div>
</div>

<div class="container mt-5 pt-5 mb-5" id="features">
    <div class="row text-center">

        <div class="col-md-4 mb-4">
            <div class="card p-4 feature-card">
                <span class="feature-icon">📚</span>
                <h5>Organized Learning</h5>
                <p class="text-muted small">Access all your subjects and notes through a clean, hierarchical filing system.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card p-4 feature-card">
                <span class="feature-icon">✅</span>
                <h5>Task Tracking</h5>
                <p class="text-muted small">Never miss a deadline again with our integrated priority-based task manager.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card p-4 feature-card">
                <span class="feature-icon">📈</span>
                <h5>Progress Monitoring</h5>
                <p class="text-muted small">Visualize your grades and attendance trends with beautiful real-time charts.</p>
            </div>
        </div>

    </div>
</div>

<div class="container mb-5">
    <div class="card p-5 feature-card" style="background: linear-gradient(to right, #ffffff, #f1f5f9);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold">Why Study Portal?</h3>
                <p class="lead fs-6">
                    We built this portal to eliminate academic clutter. By centralizing your study materials and tracking your growth, we help you focus on what actually matters: **learning.**
                </p>
            </div>
            <div class="col-md-4 text-center">
                <a href="register.php" class="btn btn-primary-custom btn-custom">Start Your Journey</a>
            </div>
        </div>
    </div>
</div>

<div class="text-center p-4 border-top" style="color: #64748b;">
    © 2026 <strong>StudyPortal</strong> | Empowering students everywhere.
</div>

</body>
</html>