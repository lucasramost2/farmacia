<?php
require 'conexao_pdo.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $unidade = trim($_POST['unidade']);
    $estoque = (int)$_POST['estoque'];
    $preco = (float)$_POST['preco'];

    if ($nome && $unidade && $estoque >= 0 && $preco >= 0) {
        $stmt = $pdo->prepare("INSERT INTO materiais (nome, unidade, estoque_atual, preco) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $unidade, $estoque, $preco]);
        $msg = "Material cadastrado com sucesso!";
    } else {
        $msg = "Preencha corretamente todos os campos.";
    }
}
?>
<h2>Novo Material</h2>
<form method="post">
  Nome: <input name="nome" required><br>
  Unidade: <input name="unidade" required><br>
  Estoque Atual: <input type="number" name="estoque" min="0" required><br>
  Preço: <input type="number" name="preco" step="0.01" min="0" required><br>
  <button type="submit">Salvar</button>
</form>
<p><?= htmlspecialchars($msg) ?></p>
<a href="index.php">Voltar</a>