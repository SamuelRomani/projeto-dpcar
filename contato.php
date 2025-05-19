<?php
require_once("cabecalho.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = htmlspecialchars(trim($_POST["nome"] ?? ''));
    $email = htmlspecialchars(trim($_POST["email"] ?? ''));
    $mensagem_texto = htmlspecialchars(trim($_POST["mensagem"] ?? ''));

    if (empty($nome) || empty($email) || empty($mensagem_texto)) {
        $mensagem = "<p class='mensagem'>Todos os campos são obrigatórios.</p>";
    } else {
        // Simula envio (aqui poderia integrar com PHPMailer, por exemplo)
        $mensagem = "<p class='mensagem'><span>Mensagem enviada com sucesso!</span></p>";
    }
}
?>

<div class="geral">
    <h2>Fale Conosco</h2>
    <?= $mensagem ?>
    <form method="POST" action="contato.php">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required>

        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required>

        <label for="mensagem">Mensagem:</label>
        <textarea name="mensagem" id="mensagem" rows="5" required></textarea>

        <br>
        <input type="submit" value="Enviar" class="botao">
    </form>
</div>

<?php require_once("rodape.php"); ?>
