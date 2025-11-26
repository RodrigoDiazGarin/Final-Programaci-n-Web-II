<?php include 'components/header.php'; ?>

<!-- HERO SOLO CON IMAGEN DE FONDO -->
<div class="hero-section text-white d-flex align-items-center"
    style="
        height: 45vh;
        background: url('assets/about.jpg') center/cover no-repeat;
        background-blend-mode: darken;
        background-color: rgba(0,0,0,0.4);
        background-position-y: 30%;
     ">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Sobre la Banda</h1>
        <p class="fs-5">Nuestra historia y nuestro equipo</p>
    </div>
</div>

<div class="container mt-5">

    <!-- SECCIÓN HISTORIA -->
    <div class="mb-5">
        <h2 class="fw-bold mb-3 text-center">Historia</h2>
        <p class="fs-5">
            Flamingo es una banda de Escobar, provincia de Buenos Aires, Argentina, formada por Miguel Catulo, Agustín González,
            Rodrigo Díaz Garín y Joaquín Catulo. El proyecto nació en 2018 e hizo su debut a principios de 2019 con su disco homónimo el cual,
            por medio de géneros variados explora diversos conceptos de adolescentes buscando su lugar en el mundo.
            En plena pandemia lanzó un sencillo llamado "Marta" que habla sobre tartas.
            Luego de un largo hiato, la banda vuelve de manera inevitable
            con un objetivo muy claro, lanzar su segundo disco. En 2025 sale "Noctámbulo",
            un trabajo que denota una evolución en el grupo en cuanto a experiencia y madurez.
            Este album conceptual contiene 11 canciones compuestas a partir de los pensamientos que aparecen cuando cae la noche y no se concilia el sueño.
        </p>
    </div>

    <!-- SECCIÓN INTEGRANTES -->
    <h2 class="fw-bold text-center mb-4">Integrantes</h2>

    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <?php
            $img = "assets/members/migue.jpg";
            $title = "Miguel Catulo";
            $subtitle = "Guitarra/Voz";
            include 'components/card.php';
            ?>
        </div>

        <div class="col-md-3">
            <?php
            $img = "assets/members/joaco.jpg";
            $title = "Joaquín Catulo";
            $subtitle = "Bajo/Voz";
            include 'components/card.php';
            ?>
        </div>

        <div class="col-md-3">
            <?php
            $img = "assets/members/agus.jpg";
            $title = "Agustín González";
            $subtitle = "Guitarra/Voz";
            include 'components/card.php';
            ?>
        </div>

        <div class="col-md-3">
            <?php
            $img = "assets/members/rolo.jpg";
            $title = "Rodrigo Díaz Garín";
            $subtitle = "Batería/Voz";
            include 'components/card.php';
            ?>
        </div>
    </div>

</div>

<?php include 'components/footer.php'; ?>