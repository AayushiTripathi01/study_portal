<?php
include("config/db.php");
include("layout.php");

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user'];

// --- FETCH STATS FOR THE "ID CARD" ---
$count_sub = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM subjects WHERE user_id='$user_id'"))['total'];
$count_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id='$user_id' AND status='completed'"))['total'];
$count_notes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notes WHERE user_id='$user_id'"))['total'];

// Fetch Secret Key Status
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT secret_key FROM users WHERE id='$user_id'"));
$has_key = !empty($user_data['secret_key']);

// Determine "Student Rank"
$rank = "Novice Scholar";
if($count_tasks > 5) $rank = "Consistent Learner";
if($count_tasks > 15) $rank = "Master Researcher";
if($count_tasks > 30) $rank = "Academic Elite";
?>

<style>
    .profile-container { max-width: 1000px; margin: 0 auto; padding-bottom: 50px; }
    .page-title { font-weight: 800; font-size: 3rem; letter-spacing: -2px; color: #1e293b; margin-bottom: 40px; }

    /* --- THE STUDENT ID CARD --- */
    .id-card {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 50px;
        padding: 50px;
        display: flex;
        align-items: center;
        gap: 50px;
        position: relative;
        overflow: hidden;
    }

    .id-card::before {
        content: "STUDENT ID";
        position: absolute;
        top: 20px;
        right: 40px;
        font-weight: 900;
        font-size: 4rem;
        opacity: 0.03;
        letter-spacing: 10px;
    }

    .avatar-circle {
        width: 180px;
        height: 180px;
        background: linear-gradient(135deg, var(--primary), #a855f7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
        color: white;
        font-weight: 800;
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
    }

    .id-info h2 { font-weight: 800; font-size: 2.5rem; color: #1e293b; margin-bottom: 5px; }
    .id-rank {
        display: inline-block;
        background: var(--primary);
        color: white;
        padding: 6px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 20px;
    }

    /* --- STATS GRID --- */
    .stat-pill {
        background: rgba(255, 255, 255, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 30px;
        padding: 25px;
        text-align: center;
        transition: 0.3s;
    }
    .stat-pill:hover { background: rgba(255, 255, 255, 0.5); transform: translateY(-5px); }
    .stat-number { font-weight: 800; font-size: 2rem; color: #1e293b; display: block; }
    .stat-label { font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }

    /* --- SETTINGS SECTION --- */
    .settings-box {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 40px;
        padding: 40px;
        margin-top: 40px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .settings-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        background: rgba(255,255,255,0.4);
        border-radius: 20px;
        text-decoration: none;
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 10px;
        transition: 0.3s;
    }
    .settings-link:hover { background: white; transform: translateX(10px); color: var(--primary); }
    
    .recovery-status {
        background: rgba(99, 102, 241, 0.1) !important;
        cursor: default !important;
    }
</style>

<div class="profile-container">
    <h1 class="page-title">Profile.</h1>

    <div class="id-card shadow-sm mb-5">
        <div class="avatar-circle">
            <?php echo strtoupper(substr($username, 0, 1)); ?>
        </div>
        <div class="id-info">
            <span class="id-rank"><?php echo $rank; ?></span>
            <h2><?php echo htmlspecialchars($username); ?></h2>
            <p class="text-secondary fw-bold">Student Portal Member since <?php echo date('Y'); ?></p>
            
            <div class="d-flex gap-3 mt-4">
                <div class="text-center">
                    <span class="stat-number"><?php echo $count_sub; ?></span>
                    <span class="stat-label">Subjects</span>
                </div>
                <div class="vr mx-3 opacity-25"></div>
                <div class="text-center">
                    <span class="stat-number"><?php echo $count_tasks; ?></span>
                    <span class="stat-label">Tasks Done</span>
                </div>
                <div class="vr mx-3 opacity-25"></div>
                <div class="text-center">
                    <span class="stat-number"><?php echo $count_notes; ?></span>
                    <span class="stat-label">Notes</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-pill">
                <span class="stat-number">🚀</span>
                <span class="stat-label">Level <?php echo floor($count_tasks / 5) + 1; ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-pill">
                <span class="stat-number">🔑</span>
                <span class="stat-label">Recovery Key: <?php echo $has_key ? 'Active' : 'Missing'; ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-pill">
                <span class="stat-number">🛡️</span>
                <span class="stat-label">Verified Student</span>
            </div>
        </div>
    </div>

    <div class="settings-box">
        <h4 class="fw-800 mb-4 px-3">Account Management</h4>
        
        <div class="settings-link recovery-status">
            <span>🛡️ Identity Recovery Key</span>
            <span class="badge <?php echo $has_key ? 'bg-success' : 'bg-danger'; ?> rounded-pill">
                <?php echo $has_key ? 'Secure' : 'Action Required'; ?>
            </span>
        </div>

        <a href="edit_profile.php" class="settings-link">
            <span>👤 Edit Profile & Recovery Settings</span>
            <span>→</span>
        </a>
        
        <a href="logout.php" class="settings-link text-danger">
            <span>🚪 Logout from Session</span>
            <span>→</span>
        </a>
    </div>
</div>

</body>
</html>