<?php
require_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Campos obrigatórios
    $idveiculo = isset($_POST['idveiculo']) ? (int)$_POST['idveiculo'] : null;
    $modelo = $_POST['modelo'] ?? '';
    $combustivel = $_POST['combustivel'] ?? '';
    $portas = $_POST['portas'] ?? '';
    $cambio = $_POST['cambio'] ?? '';
    $ano_fab = $_POST['ano_fab'] ?? '';
    $ano_mod = $_POST['ano_mod'] ?? '';
    $km = $_POST['km'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $preco = $_POST['preco'] ?? '';
    $placa = $_POST['placa'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $cor = $_POST['cor'] ?? '';
    $foto = '';

    // Upload da foto
    if (!empty($_FILES['foto']['name'])) {
        $nome_arquivo = uniqid() . "_" . basename($_FILES["foto"]["name"]);
        $caminho_destino = "fotos/" . $nome_arquivo;
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminho_destino)) {
            $foto = $caminho_destino;
        }
    }

    if ($idveiculo) {
        // Atualização
        $stmt = $conexao->prepare("UPDATE veiculos SET Modelos_idModelo=?, combustivel=?, portas=?, cambio=?, ano_fab=?, ano_mod=?, km=?, estado=?, preco=?, placa=?, Tipo_idTipoVeiculo=?, Cor_IdCor=?, foto=? WHERE idveiculo=?");
        $stmt->bind_param("sssssssssssisi", $modelo, $combustivel, $portas, $cambio, $ano_fab, $ano_mod, $km, $estado, $preco, $placa, $tipo, $cor, $foto, $idveiculo);
    } else {
        // Inserção
        $stmt = $conexao->prepare("INSERT INTO veiculos (Modelos_idModelo, combustivel, portas, cambio, ano_fab, ano_mod, km, estado, preco, placa, Tipo_idTipoVeiculo, Cor_IdCor, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssssss", $modelo, $combustivel, $portas, $cambio, $ano_fab, $ano_mod, $km, $estado, $preco, $placa, $tipo, $cor, $foto);
    }

    if ($stmt->execute()) {
        header("Location: veiculos.php");
        exit();
    } else {
        echo "Erro ao salvar o veículo: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Requisição inválida.";
}
?>
