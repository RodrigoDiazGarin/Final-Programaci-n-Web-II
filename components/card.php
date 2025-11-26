<div class="card border-0 h-100 text-center">
    <img src="<?= $img ?>" alt="<?= $title ?>" style="
    width: 100%;
    height: 300px;
    object-fit: cover;
    object-position: center;
    border-radius: .5rem;
    ">
    <div class="card-body">
        <h5 class="fw-bold"><?= $title ?></h5>
        <?php if (!empty($subtitle)) : ?>
            <p class="text-muted"><?= $subtitle ?></p>
        <?php endif; ?>
    </div>
</div>