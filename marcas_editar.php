<?php
require_once("cabecalho.php");
require_once("conexao.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$nome_marca = '';

if ($id) {
    $stmt = $conexao->prepare("SELECT nome_marca FROM Marcas WHERE idMarca = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nome_marca);
    $stmt->fetch();
    $stmt->close();
}
?>

<div class="geral">
    <h2><?= $id ? "Editar Marca" : "Cadastrar Nova Marca" ?></h2>
    <form method="POST" action="marcas_salvar.php">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label for="nome_marca">Nome da Marca:</label>
        <input type="text" name="nome_marca" id="nome_marca" value="<?= htmlspecialchars($nome_marca) ?>" required>
        <br><br>
        <input type="submit" class="botao" value="Salvar">
        <a href="veiculos.php" class="botao">Cancelar</a>
    </form>
</div>

<?php require_once("rodape.php"); ?>
