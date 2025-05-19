<?php
require_once("cabecalho.php");
require_once("conexao.php");
?>

<body>
<div class="geral">
    <a href="veiculos_editar.php" title="Inserir novo veículo">
        <input class="botao" type="button" value="Inserir Novo">
    </a>
    <a href="marcas_editar.php" title="Inserir nova marca">
        <input class="botao" type="button" value="Inserir Nova Marca">
    </a>
    <br><br>

    <?php
    $sql = "SELECT
                v.idVeiculo,
                v.ano_fab,
                v.ano_mod,
                ma.nome_marca,
                mo.nome_mod,
                v.preco,
                v.foto
            FROM
                Veiculos v
                LEFT JOIN Modelos mo ON mo.idModelo = v.Modelos_idModelo
                LEFT JOIN Marcas ma ON ma.idMarca = mo.Marcas_idMarca
            WHERE
                v.data_exclusao IS NULL
            ORDER BY
                v.preco";

    $resultado = $conexao->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        echo "<table><tr>";
        while ($dados = $resultado->fetch_assoc()) {
            $idVeiculo = (int)$dados['idVeiculo'];
            $ano_fab = htmlspecialchars($dados['ano_fab']);
            $ano_mod = htmlspecialchars($dados['ano_mod']);
            $nome_marca = htmlspecialchars($dados['nome_marca']);
            $nome_mod = htmlspecialchars($dados['nome_mod']);
            $preco = number_format($dados['preco'], 2, ',', '.');
            $foto = htmlspecialchars($dados['foto']);

            echo "<td align='center'>
                    <img src='{$foto}' height='170px'><br>
                    {$nome_marca} {$nome_mod}<br>
                    {$ano_fab} / {$ano_mod}<br>
                    <b>R$ {$preco}</b><br>
                    <a href='veiculos_editar.php?idveiculo={$idVeiculo}' title='Editar'>
                        <img src='imagens/editar.png' width='18'>
                    </a>
                    <a href='veiculos_visualizar.php?idveiculo={$idVeiculo}' title='Visualizar'>
                        <img src='imagens/visualizar.png' width='18'>
                    </a>
                    <a href='veiculos_excluir.php?idveiculo={$idVeiculo}' title='Excluir' onclick='return valida_exc()'>
                        <img src='imagens/excluir.png' width='18'>
                    </a>
                  </td>";
        }
        echo "</tr></table>";
    } else {
        echo "<p>Nenhum veículo cadastrado.</p>";
    }
    ?>
</div>
</body>

<?php require_once("rodape.php"); ?>
