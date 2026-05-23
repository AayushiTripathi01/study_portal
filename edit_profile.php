<?php
include("config/db.php");
include("layout.php");

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current data to pre-fill the Secret Key field
$current_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

// --- LOGIC: Update Profile ---
if (isset($_POST['update_profile'])) {
    $new_user = mysqli_real_escape_string($conn, $_POST['username']);
    $new_key = mysqli_real_escape_string($conn, $_POST['secret_key']);
    $new_pass = $_POST['new_password'];

    // Update Username and Secret Key
    // We try 'username' first, if it fails, we try 'user'
    $sql_user = "UPDATE users SET username='$new_user', secret_key='$new_key' WHERE id='$user_id'";
    
    if (mysqli_query($conn, $sql_user)) {
        $_SESSION['user'] = $new_user; 
        $message = "Settings updated successfully!";
    } else {
        $sql_alt = "UPDATE users SET user='$new_user', secret_key='$new_key' WHERE id='$user_id'";
        mysqli_query($conn, $sql_alt);
        $_SESSION['user'] = $new_user;
        $message = "Settings updated!";
    }

    // Handle Password Update
    if (!empty($new_pass)) {
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed_pass' WHERE id='$user_id'");
        $message = "Profile, Key, and Password updated!";
    }
    
    // Refresh local data for the form
    $current_data['secret_key'] = $new_key;
}
?>

<style>
    .edit-box {
        max-width: 600px;
        margin: 50px auto;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 40px;
        padding: 40px;
    }
    .form-label { font-weight: 800; font-size: 0.75rem; color: #64748b; margin-left: 10px; text-transform: uppercase; letter-spacing: 1px; }
    .glass-input {
        background: rgba(255, 255, 255, 0.3) !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        border-radius: 20px !important;
        padding: 12px 20px !important;
        margin-bottom: 20px;
        font-weight: 600;
        color: #1e293b !important;
    }
    .glass-input::placeholder { color: #94a3b8; }
</style>

<div class="container-fluid">
    <div class="edit-box shadow-lg">
        <h2 class="fw-800 mb-4" style="letter-spacing: -1px;">Account Settings</h2>

        <?php if($message): ?>
            <div class="alert alert-success border-0 rounded-pill px-4 py-2 small fw-bold mb-4"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-1">
                <label class="form-label">Display Name</label>
                <input type="text" name="username" class="form-control glass-input" value="<?php echo htmlspecialchars($_SESSION['user']); ?>" required>
            </div>

            <div class="mb-1">
                <label class="form-label">Secret Recovery Key</label>
                <input type="text" name="secret_key" class="form-control glass-input" value="<?php echo htmlspecialchars($current_data['secret_key'] ?? ''); ?>" placeholder="Enter a recovery phrase" required>
                <p class="text-muted small px-2 mb-3" style="margin-top: -10px;">Used to reset your password if you get locked out.</p>
            </div>

            <div class="mb-4">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control glass-input" placeholder="Leave blank to keep current">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="update_profile" class="btn btn-primary rounded-pill w-100 py-3 fw-bold">Save Changes</button>
                <a href="profile.php" class="btn btn-light rounded-pill w-100 py-3 fw-bold bg-white">Cancel</a>
            </div>
        </form>
    </div>
</div>

</div> </body>
</html>