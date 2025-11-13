<?php
$servidor = "sql207.infinityfree.com";
$usuario = "if0_40292831";
$password = "BCMVkuitnprRPAY";
$base = "if0_40292831_epiz_12345678_bife";

//$servidor = "LocalHost";
//$usuario = "root";
//$password = "";
//$base = "combos";


$conexion = mysqli_connect($servidor, $usuario, $password, $base);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
<?php
//if ($conexion) echo "Conexión OK"; 
//else echo "Error de conexión";
?>