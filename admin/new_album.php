<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar que sea admin
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
    header("Location: index.php?view=home&error=Access denied");
    exit;
}

include '../components/header.php';
?>

<div class="container mt-5" style="max-width: 700px;">
    <h1 class="mb-4">Add Album</h1>

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Album added successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="actions/process_new_album.php" method="POST" enctype="multipart/form-data"
        class="border p-4 rounded bg-light">

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label">Album Title</label>
            <input type="text" name="title" class="form-control" required
                value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>

        <!-- Release Date -->
        <div class="mb-3">
            <label class="form-label">Release Date</label>
            <input type="date" name="release_date" class="form-control" required
                value="<?= htmlspecialchars($_POST['release_date'] ?? '') ?>">
        </div>

        <!-- Cover -->
        <div class="mb-3">
            <label class="form-label">Album Cover</label>
            <input type="file" name="cover" id="coverInput" class="form-control" accept="image/*" required>
        </div>

        <!-- Preview -->
        <div class="text-center mb-3">
            <img id="previewImage" src="" alt="Cover preview"
                style="max-width: 250px; display: none; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
        </div>

        <button class="btn btn-dark btn-lg">Save Album</button>
    </form>
</div>

<script>
    document.getElementById('coverInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImage');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = "";
            preview.style.display = 'none';
        }
    });
</script>

<?php include '../components/footer.php'; ?>