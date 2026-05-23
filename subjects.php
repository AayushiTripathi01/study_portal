<?php
include("config/db.php");
include("layout.php");

$user_id = $_SESSION['user_id'];
$message = "";

/* ADD SUBJECT LOGIC */
if(isset($_POST['add_subject'])){
    $subject = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $sql = "INSERT INTO subjects (user_id, subject_name) VALUES ('$user_id', '$subject')";
    if(mysqli_query($conn, $sql)){
        $message = "New subject integrated successfully!";
    }
}

/* DELETE SUBJECT LOGIC */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM subjects WHERE id='$id' AND user_id='$user_id'");
    echo "<script>window.location.href='subjects.php';</script>";
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM subjects WHERE user_id='$user_id' ORDER BY id DESC");
?>

<style>
    /* --- THE HEADER SECTION --- */
    .page-title {
        font-weight: 800;
        font-size: 3.2rem;
        letter-spacing: -2px;
        color: #1e293b;
        margin-bottom: 5px;
    }

    /* --- THE SUBJECT CARD --- */
    .subject-glass-card {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 40px;
        padding: 40px 30px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        text-align: center;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .subject-glass-card:hover {
        transform: translateY(-12px);
        background: rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        border-color: var(--primary);
    }

    /* Fixing the "Plain" look with a Badge */
    .subject-badge {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--primary);
        background: rgba(99, 102, 241, 0.1);
        padding: 5px 15px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 15px;
    }

    .subject-name {
        font-weight: 800;
        font-size: 1.6rem;
        color: #1e293b;
        margin-bottom: 20px;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    /* Decorative Accent line */
    .title-accent {
        width: 30px;
        height: 5px;
        background: var(--primary);
        border-radius: 10px;
        margin: 0 auto 25px auto;
        transition: 0.4s ease;
    }

    .subject-glass-card:hover .title-accent {
        width: 60px;
        background: linear-gradient(90deg, var(--primary), #a855f7);
    }

    /* Delete Button Styling */
    .delete-cross {
        position: absolute;
        top: 25px;
        right: 25px;
        width: 30px;
        height: 30px;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 12px;
        transition: 0.3s;
        opacity: 0; /* Hidden until hover */
    }

    .subject-glass-card:hover .delete-cross { opacity: 1; }
    .delete-cross:hover { background: #ef4444; color: white; transform: rotate(90deg); }

    /* Floating Add Input */
    .add-subject-container {
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        border-radius: 30px;
        padding: 15px;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .glass-input {
        background: transparent !important;
        border: none !important;
        padding: 12px 20px !important;
        font-weight: 600;
        color: #1e293b !important;
    }
</style>

<div class="container-fluid">
    
    <div class="row align-items-center mb-5">
        <div class="col-md-7">
            <h1 class="page-title">Subjects.</h1>
            <p class="text-secondary fs-5">Manage your academic modules and curriculum.</p>
        </div>
        <div class="col-md-5">
            <div class="add-subject-container shadow-sm">
                <form method="POST" class="d-flex gap-2">
                    <input type="text" name="subject_name" class="form-control glass-input" placeholder="Enter subject name..." required>
                    <button name="add_subject" class="btn btn-primary rounded-pill px-4 fw-bold">Add</button>
                </form>
            </div>
        </div>
    </div>

    <?php if($message != ""): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-pill px-4 mb-4" style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
            ✨ <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 col-lg-3">
                <div class="subject-glass-card">
                    <a href="?delete=<?php echo $row['id']; ?>" class="delete-cross" onclick="return confirm('Remove this subject?')">✕</a>
                    
                    <div class="subject-badge">Module</div>
                    
                    <h3 class="subject-name">
                        <?php echo htmlspecialchars($row['subject_name']); ?>
                    </h3>
                    
                    <div class="title-accent"></div>

                    <a href="tasks.php?subject_id=<?php echo $row['id']; ?>" class="btn btn-white w-100 rounded-pill py-2 shadow-sm fw-bold border-0" style="background: white; color: var(--primary);">
                        View Folder
                    </a>
                </div>
            </div>
        <?php endwhile; ?>

        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="col-12 text-center py-5">
                <div class="glass-card d-inline-block px-5 py-4" style="border-radius: 30px;">
                    <p class="text-secondary m-0">No subjects found. Use the bar above to add your first one!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

</div> </body>
</html>