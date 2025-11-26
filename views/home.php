<?php include 'components/header.php';
require_once 'db/connection.php'; ?>

<?php include 'components/hero.php'; ?>

<div class="container mt-5" id="fechas">

    <h2 class="fw-bold mb-4">Próximas Fechas</h2>

    <?php
    $db = getDB();

    $porPagina = 7;
    $pagina = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
    $offset = ($pagina - 1) * $porPagina;

    $total = $db->querySingle("SELECT COUNT(*) FROM eventos");

    $query = $db->prepare("SELECT * FROM eventos ORDER BY fecha LIMIT :limit OFFSET :offset");
    $query->bindValue(':limit', $porPagina, SQLITE3_INTEGER);
    $query->bindValue(':offset', $offset, SQLITE3_INTEGER);
    $result = $query->execute();

    if (!$result) {
        header("Location: error.php");
        exit;
    }

    $totalPaginas = ceil($total / $porPagina);
    ?>

    <?php include 'components/event_list.php'; ?>

    <?php
    $totalPaginas = ceil($total / $porPagina);
    if ($totalPaginas > 1):
    ?>
        <nav class="mt-3">
            <ul class="pagination justify-content-center"
                style="
                --bs-pagination-color: #000;
                --bs-pagination-hover-color: #000;
                --bs-pagination-active-bg: #000;
                --bs-pagination-active-border-color: #000;
                --bs-pagination-border-color: #dee2e6;
                --bs-pagination-hover-bg: #e9ecef;
                --bs-pagination-focus-box-shadow: none;
            ">
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?= ($i == $pagina ? 'active' : '') ?>">
                        <a class="page-link" href="?p=<?= $i ?>#fechas">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

</div>

<?php include 'components/footer.php'; ?>