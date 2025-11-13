<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
include 'conexion.php';

// Forzamos UTF-8
mysqli_set_charset($conexion, "utf8");

// Obtenemos los datos de la base de datos
$sql = "SELECT nombre, votos FROM combos";
$consulta = mysqli_query($conexion, $sql);

$labels = [];
$data = [];

while ($fila = mysqli_fetch_assoc($consulta)) {
    $labels[] = utf8_encode($fila['nombre']); // UTF-8
    $data[] = (int)$fila['votos'];             // valores como enteros
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - BifeConJuguito</title>
    <link rel="stylesheet" href="css/estilos.css">
    <!-- Chart.js UMD para evitar problemas en InfinityFree -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
</head>
<body>
    <h1>📊 Resultados de la Votación</h1>

    <div class="chart-container" style="width: 700px; max-width: 90%; margin: auto;">
        <canvas id="MiChartJS" width="700" height="400"></canvas>
    </div>

    <script>
        // Arrays desde PHP
        var labels = <?php echo json_encode($labels); ?>;
        var data = <?php echo json_encode($data); ?>;

        // Debug opcional
        console.log("Labels:", labels);
        console.log("Data:", data);

        var ctx = document.getElementById('MiChartJS').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad de votos',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1 // unidades de 1
                        }
                    }
                }
            }
        });
    </script>

    <p style="text-align:center; margin-top: 20px;">
        <a href="formulario.php">Volver a votar</a>
    </p>
</body>
</html>
