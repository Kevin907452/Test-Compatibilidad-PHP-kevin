<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test de Compatibilidad</title>
    <link rel="stylesheet" href="test.css">
    
</head>
<body>

<div class="container">
    <h2>Calculadora del Amor</h2>
    <form method="POST">
        <input type="text" name="nombre1" placeholder="Nombre Persona 1" required>
        <input type="text" name="nombre2" placeholder="Nombre Persona 2" required>
        <button type="submit" name="calcular">Calcular Compatibilidad</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $nombre1 = $_POST['nombre1'];
        $nombre2 = $_POST['nombre2'];
        $alias = "";
        $porcentaje = 0;

        $porcentaje += strlen($nombre1) + strlen($nombre2);

        if (str_contains(strtolower($nombre1), 'a')) { $porcentaje += 15; }
        if (str_contains(strtolower($nombre2), 'a')) { $porcentaje += 15; }

        $porcentaje += random_int(0, 30);

        $alias = substr($nombre1, 0, 2) . substr($nombre2, 0, 2);

        echo "<div class='resultado'>";
        echo "<strong>Persona 1:</strong> " . $nombre1 . "<br>";
        echo "<strong>Persona 2:</strong> " . $nombre2 . "<br>";
        echo "<strong>Alias de Pareja:</strong> " . strtoupper($alias) . "<br>";
        echo "<strong>Porcentaje de Compatibilidad:</strong> " . $porcentaje . "%";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
