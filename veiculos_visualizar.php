<?php
require_once("cabecalho.php");
require_once("conexao.php");

if (isset($_GET['idveiculo']) && is_numeric($_GET['idveiculo'])) {
    $idveiculo = (int)$_GET['idveiculo'];

    $stmt = $conexao->prepare("
        SELECT v.*, mo.nome_mod, ma.nome_marca, tv.nome_tipoVeiculo, c.nome_cor
        FROM veiculos v
        LEFT JOIN Modelos mo ON mo.idModelo = v.Modelos_idModelo
        LEFT JOIN Marcas ma ON ma.idMarca = mo.Marcas_idMarca
        LEFT JOIN TipoVeiculo tv ON tv.idTipoVeiculo = v.Tipo_idTipoVeiculo
        LEFT JOIN Cor c ON c.IdCor = v.Cor_IdCor
        WHERE v.idveiculo = ? AND v.data_exclusao IS NULL
    ");
    $stmt->bind_param("i", $idveiculo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $veiculo = $resultado->fetch_assoc();
        ?>

        <div class="geral">
            <h2>Detalhes do Veículo</h2>
            <img src="<?= htmlspecialchars($veiculo['foto']) ?>" alt="Foto do Veículo" style="height:200px;"><br><br>
            <strong><?= htmlspecialchars($veiculo['nome_marca']) ?> <?= htmlspecialchars($veiculo['nome_mod']) ?></strong><br>
            Ano: <?= htmlspecialchars($veiculo['ano_fab']) ?> / <?= htmlspecialchars($veiculo['ano_mod']) ?><br>
            KM: <?= htmlspecialchars($veiculo['km']) ?><br>
            Estado: <?= $veiculo['estado'] == 1 ? 'Novo' : 'Seminovo' ?><br>
            Combustível: <?= htmlspecialchars($veiculo['combustivel']) ?><br>
            Câmbio: <?= htmlspecialchars($veiculo['cambio']) ?><br>
            Portas: <?= htmlspecialchars($veiculo['portas']) ?><br>
            Tipo: <?= htmlspecialchars($veiculo['nome_tipoVeiculo']) ?><br>
            Cor: <?= htmlspecialchars($veiculo['nome_cor']) ?><br>
            Placa: <?= htmlspecialchars($veiculo['placa']) ?><br>
            Preço: <b>R$ <?= number_format($veiculo['preco'], 2, ',', '.') ?></b><br>
        </div>

        <?php
    } else {
        echo "<p>Veículo não encontrado ou foi excluído.</p>";
    }

    $stmt->close();
} else {
    echo "<p>ID inválido.</p>";
}

require_once("rodape.php");
?>
