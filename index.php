<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>cadadtro</title>
</head>
<body>
    

    <?php

include 'conequitando.php';


$nome = $_POST['nome'];
$idade = $_POST['idade'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$paises = $_POST['pais'];

$mysqli->query("INSERT INTO dados (nome, idade, email, senha , pais) VALUES ('$nome', '$idade', '$email', '$senha' , '$paises')");



echo '<div class="sucesso">Dados inseridos com sucesso! </div>';



$mysqli->close();
?>
    
    

</body>
</html>