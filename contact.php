<?php include 'components/header.php'; ?>

<div class="container mt-4">

    <div class="row g-4 align-items-center">

        <!-- FORMULARIO -->
        <div class="col-md-6">

            <h1 class="mb-4">Contacto</h1>

            <form action="procesar_contacto.php" method="POST" class="border p-4 rounded bg-light shadow-sm">

                <!-- Nombre -->
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <!-- Teléfono -->
                <div class="mb-3">
                    <label class="form-label">Número de teléfono</label>
                    <input type="number" name="telefono" class="form-control">
                </div>

                <!-- Select -->
                <div class="mb-3">
                    <label class="form-label">Motivo de contacto</label>
                    <select name="motivo" class="form-select" required>
                        <option value="">Seleccionar...</option>
                        <option value="contratacion">Contratación</option>
                        <option value="prensa">Prensa</option>
                        <option value="fans">Mensaje de fans</option>
                    </select>
                </div>

                <!-- Mensaje -->
                <div class="mb-3">
                    <label class="form-label">Mensaje</label>
                    <textarea name="mensaje" class="form-control" rows="5" required></textarea>
                </div>

                <button class="btn btn-dark btn-lg w-100">Enviar mensaje</button>
            </form>
        </div>

        <!-- IMAGEN -->
        <div class="col-md-6">
            <img src="assets/contact.jpg"
                alt="Imagen de contacto"
                class="img-fluid rounded shadow"
                style="object-fit: cover; width: 100%; height: 550px;">
        </div>

    </div>

</div>

<?php include 'components/footer.php'; ?>