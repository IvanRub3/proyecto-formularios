<?php
require_once 'includes/config.php';
require_once 'includes/datos.php';
include 'includes/header.php';
?>

<h2>Consulta los nominados</h2>
<p class="note">Selecciona una de las cinco categorías de premios de 2026.</p>

<?php if (isset($_GET['error']) && is_string($_GET['error'])): ?>
    <div class="card">
        <strong>Error:</strong>
        <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<form action="procesar.php" method="POST">

    <label for="nombre">Nombre del participante:</label>

    <input type="text"
           id="nombre"
           name="nombre"
           placeholder="Introduce tu nombre"
           maxlength="80"
           required>

    <label for="categoria">Categoria de premios:</label>

    <select id="categoria" name="categoria" required>

        <option value="">-- Selecciona --</option>

        <?php foreach ($categorias as $categoria): ?>

            <option value="<?php echo $categoria; ?>">
                <?php echo $categoria; ?>
            </option>

        <?php endforeach; ?>

    </select>

    <label for="plataforma">Plataforma favorita:</label>

    <select id="plataforma" name="plataforma" required>

        <option value="">-- Selecciona --</option>

        <?php foreach ($plataformas as $clave => $valor): ?>

            <option value="<?php echo $clave; ?>">
                <?php echo $valor; ?>
            </option>

        <?php endforeach; ?>

    </select>

    <label for="comentario">Comentario:</label>

    <textarea id="comentario"
              name="comentario"
              rows="4"
              maxlength="500"
              placeholder="Escribe tu opinion"></textarea>

    <button type="submit">
        Consultar nominados
    </button>

</form>

<?php include 'includes/footer.php'; ?>