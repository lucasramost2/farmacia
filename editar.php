<?php
require 'conexao_pdo.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM materiais WHERE id = ?");
$stmt->execute([$id]);
$m = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$m) { die("Material não encontrado."); }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $unidade = $_POST['unidade'];
    $estoque = (int)$_POST['estoque'];
    $preco = (float)$_POST['preco'];

    if ($nome && $unidade && $estoque >= 0 && $preco >= 0) {
        $stmt = $pdo->prepare("UPDATE materiais SET nome=?, unidade=?, estoque_atual=?, preco=? WHERE id=?");
        $stmt->execute([$nome, $unidade, $estoque, $preco, $id]);
        $msg = "Material atualizado com sucesso!";
    } else {
        $msg = "Preencha corretamente.";
    }
}
?>
<h2>Editar Material</h2>
<form method="post">
  Nome: <input name="nome" value="<?= htmlspecialchars($m['nome']) ?>"><br>
  Unidade: <input name="unidade" value="<?= htmlspecialchars($m['unidade']) ?>"><br>
  Estoque Atual: <input type="number" name="estoque" min="0" value="<?= $m['estoque_atual'] ?>"><br>
  Preço: <input type="number" step="0.01" min="0" name="preco" value="<?= $m['preco'] ?>"><br>
  <button type="submit">Salvar</button>
</form>
<p><?= htmlspecialchars($msg) ?></p>
<a href="index.php">Voltar</a>