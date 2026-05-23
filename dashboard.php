<?php
include("config/db.php");
include("layout.php");

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user'];

// Stats Logic
$res1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM subjects WHERE user_id='$user_id'");
$subjects = mysqli_fetch_assoc($res1)['total'];
$res2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id='$user_id'");
$tasks = mysqli_fetch_assoc($res2)['total'];
$res3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id='$user_id' AND status='completed'");
$completed = mysqli_fetch_assoc($res3)['total'];

$progress = ($tasks > 0) ? ($completed / $tasks) * 100 : 0;
?>

<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 40px;
        padding: 35px;
        transition: 0.3s ease;
    }

    /* THE PIE CHART (Circular Progress) */
    .pie-chart {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: radial-gradient(closest-side, rgba(255,255,255,0.8) 80%, transparent 81%),
                    conic-gradient(#6366f1 <?php echo $progress; ?>%, rgba(0,0,0,0.05) 0);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.15);
    }

    .pie-chart span { font-size: 2rem; font-weight: 800; color: #1e293b; }

    .stat-label { font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }
    .stat-value { font-size: 2.5rem; font-weight: 800; color: #1e293b; }

    .momentum-bar { height: 12px; background: rgba(0,0,0,0.05); border-radius: 20px; overflow: hidden; margin-top: 10px; }
    .momentum-fill { background: #6366f1; height: 100%; border-radius: 20px; }
</style>

<div class="mb-5">
    <h1 class="fw-800" style="font-size: 3rem; letter-spacing: -2px;">Hello, <?php echo htmlspecialchars($username); ?>.</h1>
    <p class="text-secondary fs-5">You've reached <b><?php echo round($progress); ?>%</b> of your weekly goal.</p>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="glass-card text-center h-100">
            <div class="stat-label">Subjects</div>
            <div class="stat-value"><?php echo $subjects; ?></div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="glass-card text-center h-100">
            <div class="stat-label">Tasks Left</div>
            <div class="stat-value text-danger"><?php echo ($tasks - $completed); ?></div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-800 m-0">Overall Mastery</h4>
                <p class="text-secondary small mt-1">Keep it up! You're doing great.</p>
                <button class="btn btn-primary rounded-pill btn-sm px-4 fw-bold mt-2">Details</button>
            </div>
            <div class="pie-chart">
                <span><?php echo round($progress); ?>%</span>
            </div>
        </div>
    </div>
</div>

<div class="glass-card mt-4">
    <h5 class="fw-800 mb-4">Current Momentum</h5>
    <?php 
    $momentum = mysqli_query($conn, "SELECT subjects.subject_name, COUNT(tasks.id) as t, SUM(CASE WHEN tasks.status='completed' THEN 1 ELSE 0 END) as c FROM subjects LEFT JOIN tasks ON subjects.id = tasks.subject_id WHERE subjects.user_id='$user_id' GROUP BY subjects.id");
    while($row = mysqli_fetch_assoc($momentum)): 
        $p = ($row['t'] > 0) ? ($row['c'] / $row['t']) * 100 : 0;
    ?>
    <div class="mb-4">
        <div class="d-flex justify-content-between fw-bold small">
            <span><?php echo $row['subject_name']; ?></span>
            <span><?php echo round($p); ?>%</span>
        </div>
        <div class="momentum-bar">
            <div class="momentum-fill" style="width: <?php echo $p; ?>%"></div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

</div> </body>
</html>