<?php include '../components/header.php'; ?>

<div class="container mt-5" style="max-width: 700px;">
    <h1 class="mb-4">Add Album</h1>

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success">
            Álbum agregado correctamente.
        </div>
    <?php endif; ?>


    <form action="process_new_album.php" method="POST" enctype="multipart/form-data"
        class="border p-4 rounded bg-light">

        <!-- Nombre -->
        <div class="mb-3">
            <label class="form-label">Album name</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <!-- Fecha -->
        <div class="mb-3">
            <label class="form-label">Release date</label>
            <input type="date" name="fecha_lanzamiento" class="form-control" required>
        </div>

        <!-- Imagen -->
        <div class="mb-3">
            <label class="form-label">Album cover</label>
            <input type="file" name="tapa" id="tapaInput" class="form-control" accept="image/*" required>
        </div>

        <!-- Preview -->
        <div class="text-center mb-3">
            <img id="previewImage"
                src=""
                alt="Image preview"
                style="max-width: 250px; display: none; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
        </div>

        <button class="btn btn-dark btn-lg">Save Album</button>
    </form>
</div>

<script>
    document.getElementById('tapaInput').addEventListener('change', function(event) {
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