<?php
require_once("conexao.php");

if (isset($_GET['idveiculo']) && is_numeric($_GET['idveiculo'])) {
    $idveiculo = (int)$_GET['idveiculo'];

    // Marca como excluído logicamente
    $stmt = $conexao->prepare("UPDATE veiculos SET data_exclusao = NOW() WHERE idveiculo = ?");
    $stmt->bind_param("i", $idveiculo);

    if ($stmt->execute()) {
        header("Location: veiculos.php");
        exit();
    } else {
        echo "Erro ao excluir o veículo: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID do veículo inválido.";
}
?>
