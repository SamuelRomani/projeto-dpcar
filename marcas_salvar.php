<?php
require_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    $nome_marca = trim($_POST['nome_marca'] ?? '');

    if (empty($nome_marca)) {
        echo "Nome da marca não pode estar vazio.";
        exit();
    }

    if ($id) {
        // Atualiza marca
        $stmt = $conexao->prepare("UPDATE Marcas SET nome_marca = ? WHERE idMarca = ?");
        $stmt->bind_param("si", $nome_marca, $id);
    } else {
        // Insere nova marca
        $stmt = $conexao->prepare("INSERT INTO Marcas (nome_marca) VALUES (?)");
        $stmt->bind_param("s", $nome_marca);
    }

    if ($stmt->execute()) {
        header("Location: veiculos.php");
        exit();
    } else {
        echo "Erro ao salvar marca: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Requisição inválida.";
}
?>
