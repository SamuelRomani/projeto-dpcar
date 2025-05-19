<?php
require_once("cabecalho.php");
require_once("conexao.php");

$idveiculo = isset($_GET['idveiculo']) ? (int)$_GET['idveiculo'] : null;
$dados = [];

if ($idveiculo) {
    $stmt = $conexao->prepare("SELECT * FROM veiculos WHERE idveiculo = ?");
    $stmt->bind_param("i", $idveiculo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $dados = $resultado->fetch_assoc();
    $stmt->close();
}

// Inicializa os campos para evitar erros
$campos = ['modelo','combustivel','portas','cambio','ano_fab','ano_mod','km','estado','preco','placa','tipo','cor','foto'];
foreach ($campos as $campo) {
    if (!isset($dados[$campo])) {
        $dados[$campo] = '';
    }
}
?>

<body>
<div class="geral">
    <form name="formulario" method="POST" enctype="multipart/form-data" action="veiculos_salvar.php">
        <center>
            <input type="hidden" name="idveiculo" value="<?= $idveiculo ?>">

            Marca/Modelo:
            <select name="modelo" id="appearance-select">
                <option value="">--Selecione uma opção--</option>
                <?php
                $res = $conexao->query("SELECT mo.idModelo, mo.nome_mod, ma.nome_marca
                                        FROM Modelos mo
                                        LEFT JOIN Marcas ma ON ma.idMarca = mo.Marcas_idMarca
                                        ORDER BY ma.nome_marca, mo.nome_mod");
                while ($mod = $res->fetch_assoc()) {
                    $selected = ($mod['idModelo'] == $dados['modelo']) ? 'selected' : '';
                    echo "<option value='{$mod['idModelo']}' $selected>{$mod['nome_marca']} {$mod['nome_mod']}</option>";
                }
                ?>
            </select><br><br>

            Combustível:
            <select name="combustivel" id="appearance-select">
                <option value="">--Selecione uma opção--</option>
                <?php
                $opcoes = [1 => 'Diesel', 2 => 'Etanol', 3 => 'Flex', 4 => 'Gasolina', 5 => 'Híbrido'];
                foreach ($opcoes as $valor => $nome) {
                    $selected = ($dados['combustivel'] == $valor) ? 'selected' : '';
                    echo "<option value='$valor' $selected>$nome</option>";
                }
                ?>
            </select><br>

            Portas:
            <input type="number" name="portas" class="botao" max="5" value="<?= $dados['portas'] ?>"><br><br>

            Câmbio:
            <select name="cambio" id="appearance-select">
                <option value="">--Selecione uma opção--</option>
                <option value="1" <?= $dados['cambio'] == '1' ? 'selected' : '' ?>>Automático</option>
                <option value="2" <?= $dados['cambio'] == '2' ? 'selected' : '' ?>>Manual</option>
            </select><br>

            Ano Fabricação:
            <input type="text" name="ano_fab" class="botao" maxlength="4" value="<?= $dados['ano_fab'] ?>"><br>

            Ano Modelo:
            <input type="text" name="ano_mod" class="botao" maxlength="4" value="<?= $dados['ano_mod'] ?>"><br>

            KM:
            <input type="text" name="km" class="botao" value="<?= $dados['km'] ?>"><br><br>

            Estado:
            <select name="estado" id="appearance-select">
                <option value="">--Selecione uma opção--</option>
                <option value="1" <?= $dados['estado'] == '1' ? 'selected' : '' ?>>Novo</option>
                <option value="2" <?= $dados['estado'] == '2' ? 'selected' : '' ?>>Seminovo</option>
            </select><br>

            Preço:
            <input type="text" name="preco" class="botao" value="<?= $dados['preco'] ?>"><br>

            Placa:
            <input type="text" name="placa" class="botao" maxlength="8" value="<?= $dados['placa'] ?>"><br><br>

            Tipo:
            <select name="tipo" id="appearance-select">
                <option value="">--Selecione uma opção--</option>
                <?php
                $tipos = $conexao->query("SELECT idTipoVeiculo, nome_tipoVeiculo FROM TipoVeiculo");
                while ($tipo = $tipos->fetch_assoc()) {
                    $selected = ($dados['tipo'] == $tipo['idTipoVeiculo']) ? 'selected' : '';
                    echo "<option value='{$tipo['idTipoVeiculo']}' $selected>{$tipo['nome_tipoVeiculo']}</option>";
                }
                ?>
            </select><br><br>

            Cor:
            <select name="cor" id="appearance-select">
                <option value="">--Selecione uma opção--</option>
                <?php
                $cores = $conexao->query("SELECT IdCor, nome_cor FROM Cor");
                while ($cor = $cores->fetch_assoc()) {
                    $selected = ($dados['cor'] == $cor['IdCor']) ? 'selected' : '';
                    echo "<option value='{$cor['IdCor']}' $selected>{$cor['nome_cor']}</option>";
                }
                ?>
            </select><br>

            Foto:
            <input type="file" name="foto" class="botao"><br><br>

            <input class="botao" type="submit" value="Salvar">
            <input class="botao" type="reset" value="Limpar">
        </center>
    </form>
</div>
</body>
<?php require_once("rodape.php"); ?>
