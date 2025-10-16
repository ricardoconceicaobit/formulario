<link rel="stylesheet" href="style.css">
<?php 

$hostehome = "localhost";
$bancodedados = "dados";
$usuario = "root";
$senha = "";

$mysqli = new mysqli($hostehome, $usuario, $senha, $bancodedados);

/*if ($mysqli->connect_errno) {
    echo "Falha ao conectar ao MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
}
else
    echo "Conexão bem sucedida ao banco de dados.<br>";
*/
?>