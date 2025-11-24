<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../auth.php';
require_admin();
include __DIR__ . '/../inc/header.php';
$res = $conn->query("SELECT * FROM pecas ORDER BY criado_em DESC");
?>
<h2>Produtos</h2>
<a class="btn btn-success mb-3" href="product_create.php">Criar Produto</a>
<table class="table table-dark table-striped table-sm align-middle">
  <thead><tr><th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th></th></tr></thead>
  <tbody>
    <?php while($p = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nome']) ?></td>
        <td><?= htmlspecialchars($p['categoria']) ?></td>
        <td>R$ <?= number_format($p['preco'],2,',','.') ?></td>
        <td><?= $p['estoque'] ?></td>
        <td>
          <a class="btn btn-sm btn-outline-light" href="product_edit.php?id=<?= $p['id'] ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="product_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir produto?')">Excluir</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../inc/footer.php'; ?>
