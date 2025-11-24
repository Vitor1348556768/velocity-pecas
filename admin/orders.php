<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../auth.php';
require_admin();
include __DIR__ . '/../inc/header.php';

if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $status = $action === 'approve' ? 'pago' : ($action === 'reject' ? 'recusado' : 'aguardando_pagamento');
    $stmt = $conn->prepare("UPDATE pedidos SET status=? WHERE id=?");
    $stmt->bind_param('si',$status,$id);
    $stmt->execute();
    header('Location: orders.php');
    exit;
}

$res = $conn->query("SELECT p.id, u.nome as cliente, p.total, p.status, p.metodo_pagamento, p.payment_info, p.criado_em
                     FROM pedidos p LEFT JOIN users u ON u.id = p.user_id
                     ORDER BY p.criado_em DESC");
?>
<h2>Pedidos</h2>
<table class="table table-dark table-striped table-sm align-middle">
  <thead><tr><th>ID</th><th>Cliente</th><th>Total</th><th>Método</th><th>Status</th><th>Info</th><th>Ações</th></tr></thead>
  <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['cliente'] ?? 'N/D') ?></td>
        <td>R$ <?= number_format($row['total'],2,',','.') ?></td>
        <td><?= htmlspecialchars($row['metodo_pagamento']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td><span class="small"><?= htmlspecialchars($row['payment_info']) ?></span></td>
        <td>
          <a href="orders.php?action=approve&id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Aprovar</a>
          <a href="orders.php?action=reject&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Recusar</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../inc/footer.php'; ?>
