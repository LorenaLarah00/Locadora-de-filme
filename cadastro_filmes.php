
<?php

$pdo = new PDO("mysql:host=localhost;dbname=locadora", "root", "");

if (isset($_POST['btn'])) {

    $titulo = $_POST['titulo'];
    $ano = $_POST['ano'];
    $genero = $_POST['genero'];
    $quantidade = $_POST['quantidade'];
   

    $sql = $pdo->prepare("INSERT INTO filmes(titulo, ano, genero, quantidade) 
    VALUES(:titulo, :ano, :genero, :quantidade)");

    $sql->execute([
        ":titulo" => $titulo,
        ":ano" => $ano,
        ":genero" => $genero,
        ":quantidade" => $quantidade,
    ]);

    echo "Filme cadastrado com sucesso!";
}

?>
