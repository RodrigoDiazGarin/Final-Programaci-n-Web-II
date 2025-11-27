<?php
require_once 'types/Album.php';
$albums = Album::getAll();
?>

<div class="container mt-5">
    <h1>Albums</h1>
    <a href="index.php?view=album_form" class="btn btn-dark mb-3">Add Album</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Release Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($albums as $album): ?>
                <tr>
                    <td><img src="<?= $album->getCoverPath() ?>" alt="cover" style="width:50px;"></td>
                    <td><?= htmlspecialchars($album->getTitle()) ?></td>
                    <td><?= htmlspecialchars($album->getReleaseDate()) ?></td>
                    <td>
                        <a href="index.php?view=album_form&id=<?= $album->getId() ?>" class="btn btn-sm btn-primary">Edit</a>

                        <form action="process_delete_album.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $album->getId() ?>">
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?');">Delete</button>
                        </form>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>