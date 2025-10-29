<?php
require 'conexao_pdo.php';
$busca = $_GET['busca'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM materiais WHERE nome LIKE :nome ORDER BY id DESC");
$stmt->execute([':nome' => "%$busca%"]);
$materiais = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Materiais - Farmácia Vila Boa</title>
</head>
<body>
<h2>Controle de Materiais</h2>
<form method="get">
  <input type="text" name="busca" placeholder="Buscar por nome..." value="<?= htmlspecialchars($busca) ?>">
  <button type="submit">Buscar</button>
  <a href="criar.php">Novo Material</a>
</form>

<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nome</th><th>Unidade</th><th>Estoque</th><th>Preço</th><th>Ações</th></tr>
<?php foreach($materiais as $m): ?>
<tr>
  <td><?= $m['id'] ?></td>
  <td><?= htmlspecialchars($m['nome']) ?></td>
  <td><?= htmlspecialchars($m['unidade']) ?></td>
  <td><?= $m['estoque_atual'] ?></td>
  <td>R$ <?= number_format($m['preco'], 2, ',', '.') ?></td>
  <td>
    <a href="editar.php?id=<?= $m['id'] ?>">Editar</a> |
    <a href="excluir.php?id=<?= $m['id'] ?>" onclick="return confirm('Excluir este item?')">Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>