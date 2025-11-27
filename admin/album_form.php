<?php
require_once 'types/Album.php';

$id = $_GET['id'] ?? null;
$album = $id ? Album::getById($id) : null;
?>

<div class="container mt-5" style="max-width: 700px;">
    <h1><?= $album ? 'Edit Album' : 'Add Album' ?></h1>

    <form action="process_album.php" method="POST" enctype="multipart/form-data"
        class="border p-4 rounded bg-light">

        <?php if ($album): ?>
            <input type="hidden" name="id" value="<?= $album->getId() ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Album title</label>
            <input type="text" name="title" class="form-control" required
                value="<?= $album ? htmlspecialchars($album->getTitle()) : '' ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Release date</label>
            <input type="date" name="release_date" class="form-control" required
                value="<?= $album ? htmlspecialchars($album->getReleaseDate()) : '' ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Album cover</label>
            <input type="file" name="cover" id="coverInput" class="form-control" accept="image/*">
        </div>

        <?php if ($album && $album->getCoverPath()): ?>
            <div class="mb-3">
                <img id="previewImage" src="<?= $album->getCoverPath() ?>"
                    alt="cover" style="max-width:250px; border-radius:6px;">
            </div>
        <?php else: ?>
            <div class="mb-3">
                <img id="previewImage" src="" style="display:none; max-width:250px; border-radius:6px;">
            </div>
        <?php endif; ?>

        <button class="btn btn-dark btn-lg"><?= $album ? 'Save Changes' : 'Add Album' ?></button>
    </form>
</div>

<script>
    document.getElementById('coverInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImage');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>