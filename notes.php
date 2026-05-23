<?php
include("config/db.php");
include("layout.php");

$user_id = $_SESSION['user_id'];
$message = "";

/* --- ACTION: ADD NOTE --- */
if (isset($_POST['add_note'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    
    mysqli_query($conn, "INSERT INTO notes (user_id, title, content, color) VALUES ('$user_id', '$title', '$content', '$color')");
    $message = "Note saved to your collection!";
}

/* --- ACTION: TOGGLE PIN --- */
if (isset($_GET['pin'])) {
    $id = $_GET['pin'];
    $val = $_GET['val'];
    mysqli_query($conn, "UPDATE notes SET is_pinned = $val WHERE id = '$id' AND user_id = '$user_id'");
    header("Location: notes.php");
    exit();
}

/* --- ACTION: DELETE --- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM notes WHERE id='$id' AND user_id='$user_id'");
    header("Location: notes.php");
    exit();
}

// Fetch Notes: Pinned ones first
$notes_res = mysqli_query($conn, "SELECT * FROM notes WHERE user_id='$user_id' ORDER BY is_pinned DESC, id DESC");
?>

<style>
    .page-title { font-weight: 800; font-size: 3rem; letter-spacing: -2px; color: #1e293b; }

    /* --- NOTE CARD --- */
    .note-card {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 35px;
        padding: 30px;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        margin-bottom: 25px;
        border-top: 8px solid transparent; /* For color coding */
    }

    .note-card:hover { transform: translateY(-10px); background: rgba(255, 255, 255, 0.45); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

    /* Color States */
    .note-yellow { border-top-color: #fde047; }
    .note-blue { border-top-color: #60a5fa; }
    .note-green { border-top-color: #4ade80; }
    .note-purple { border-top-color: #a855f7; }

    .note-title { font-weight: 800; font-size: 1.3rem; color: #1e293b; margin-bottom: 12px; }
    .note-content { font-size: 1rem; color: #475569; line-height: 1.6; white-space: pre-wrap; }

    /* Icons */
    .note-actions { position: absolute; top: 25px; right: 25px; display: flex; gap: 10px; opacity: 0; transition: 0.3s; }
    .note-card:hover .note-actions { opacity: 1; }
    .action-link { text-decoration: none; font-size: 1.1rem; filter: grayscale(1); transition: 0.2s; }
    .action-link:hover { filter: grayscale(0); transform: scale(1.2); }

    /* Add Box */
    .add-note-box {
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(15px);
        border-radius: 40px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        padding: 35px;
    }

    .color-radio { display: none; }
    .color-label {
        width: 25px; height: 25px; border-radius: 50%; display: inline-block;
        cursor: pointer; margin-right: 8px; border: 2px solid transparent; transition: 0.2s;
    }
    .color-radio:checked + .color-label { border-color: #1e293b; transform: scale(1.2); }
</style>

<div class="container-fluid">
    
    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <h1 class="page-title">Brain Dump.</h1>
            <p class="text-secondary">Capture ideas, snippets, and secret plans.</p>
        </div>
        <div class="col-md-6">
            <div class="search-bar p-2 bg-white bg-opacity-25 rounded-pill border border-white border-opacity-50 shadow-sm d-flex">
                <input type="text" id="noteSearch" class="form-control border-0 bg-transparent fw-bold px-4 shadow-none" placeholder="Search your notes...">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-5">
            <div class="add-note-box sticky-top" style="top: 40px;">
                <h4 class="fw-800 mb-4">New Note</h4>
                <form method="POST">
                    <input type="text" name="title" class="form-control bg-transparent border-0 fw-800 fs-4 mb-2 shadow-none" placeholder="The Big Idea..." required>
                    <textarea name="content" class="form-control bg-transparent border-0 mb-4 shadow-none" rows="6" placeholder="Start writing..." required></textarea>
                    
                    <div class="mb-4">
                        <p class="small fw-bold text-muted mb-2">PICK A CATEGORY COLOR:</p>
                        <input type="radio" name="color" value="white" id="c1" class="color-radio" checked>
                        <label for="c1" class="color-label" style="background: #fff; border: 1px solid #ddd;"></label>
                        
                        <input type="radio" name="color" value="yellow" id="c2" class="color-radio">
                        <label for="c2" class="color-label" style="background: #fde047;"></label>
                        
                        <input type="radio" name="color" value="blue" id="c3" class="color-radio">
                        <label for="c3" class="color-label" style="background: #60a5fa;"></label>
                        
                        <input type="radio" name="color" value="green" id="c4" class="color-radio">
                        <label for="c4" class="color-label" style="background: #4ade80;"></label>
                    </div>

                    <button name="add_note" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">Save to Vault</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row" id="noteGrid">
                <?php while($note = mysqli_fetch_assoc($notes_res)): ?>
                    <div class="col-md-6 note-item">
                        <div class="note-card note-<?php echo $note['color']; ?> shadow-sm">
                            <div class="note-actions">
                                <a href="?pin=<?php echo $note['id']; ?>&val=<?php echo $note['is_pinned'] ? '0' : '1'; ?>" class="action-link">
                                    <?php echo $note['is_pinned'] ? '📌' : '📍'; ?>
                                </a>
                                <a href="?delete=<?php echo $note['id']; ?>" class="action-link" onclick="return confirm('Burn this note?')">🗑️</a>
                            </div>

                            <h5 class="note-title">
                                <?php if($note['is_pinned']) echo '⭐ '; ?>
                                <?php echo htmlspecialchars($note['title']); ?>
                            </h5>
                            <div class="note-content"><?php echo htmlspecialchars($note['content']); ?></div>
                            <span class="small opacity-50 fw-bold d-block mt-3" style="letter-spacing:1px; text-transform: uppercase; font-size: 0.65rem;">
                                <?php echo date('F d, Y', strtotime($note['created_at'])); ?>
                            </span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // --- LIVE FILTER ---
    document.getElementById('noteSearch').addEventListener('keyup', function() {
        let q = this.value.toLowerCase();
        document.querySelectorAll('.note-item').forEach(card => {
            let t = card.innerText.toLowerCase();
            card.style.display = t.includes(q) ? 'block' : 'none';
        });
    });
</script>

</div> </body>
</html>