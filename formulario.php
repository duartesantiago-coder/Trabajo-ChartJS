<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BifeConJuguito - Votación</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>🍽️ Votá tu combo favorito de BifeConJuguito</h1>
    <p>Seleccioná el combo que más te guste y ayudanos a elegir el más pedido.</p>

    <form action="formulario.php" method="POST" class="formulario">
        <div class="combos-container">

            <div class="combo">
                <img src="img/insuperable.jpg" alt="Combo La Insuperable">
                <h3>Combo 1: La Insuperable</h3>
                <p>2 porciones de milanesa con puré + gaseosa + postre helado de tres sabores.</p>
                <input type="radio" name="combo" value="La insuperable" required>
            </div>

            <div class="combo">
                <img src="img/finoli.jpg" alt="Combo La Finoli">
                <h3>Combo 2: La Finoli</h3>
                <p>4 medallones de pescado + ensalada de apio + Levite pomelo + 2 muffins de tofu.</p>
                <input type="radio" name="combo" value="La Finoli">
            </div>

            <div class="combo">
                <img src="img/pesada.jpg" alt="Combo La Pesada">
                <h3>Combo 3: La Pesada</h3>
                <p>4 bombas de papa con queso + 2 porciones de tarta + 2 chuletas + 2 tortas selva negra.</p>
                <input type="radio" name="combo" value="La pesada">
            </div>

            <div class="combo">
                <img src="img/sopa.jpg" alt="Combo Sopa de Tubo">
                <h3>Combo 4: Sopa de Tubo</h3>
                <p>2 sopas de verduras + flan casero de postre.</p>
                <input type="radio" name="combo" value="Sopa de Tubo">
            </div>

            <div class="combo">
                <img src="img/patriota.jpg" alt="Combo El Patriota">
                <h3>Combo 5: El Patriota</h3>
                <p>6 empanadas de carne + gaseosa + queso con membrillo.</p>
                <input type="radio" name="combo" value="El Patriota">
            </div>

            <div class="combo">
                <img src="img/diablo.jpg" alt="Combo Diablo Ácido">
                <h3>Combo 6: Diablo Ácido</h3>
                <p>2 hamburguesas extra picantes + gaseosa + humus sabor panceta.</p>
                <input type="radio" name="combo" value="Diablo ácido">
            </div>
        </div>

        <button type="submit" name="votar">Enviar Voto</button>
    </form>

    <a href="Index.php">Ver estadisticas</a>

    <?php
    include 'conexion.php';

    if (isset($_POST['votar'])) {
        $combo = $_POST['combo'];
        $sql = "UPDATE combos SET votos = votos + 1 WHERE nombre = '$combo'";
        mysqli_query($conexion, $sql);
        echo "<p class='mensaje'>✅ ¡Gracias por votar por <strong>$combo</strong>!</p>";
    }
    ?>
</body>
</html>
