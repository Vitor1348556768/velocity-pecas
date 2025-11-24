<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../auth.php';
require_admin();
include __DIR__ . '/../inc/header.php';

$totalP = $conn->query("SELECT COUNT(*) as c FROM pecas")->fetch_assoc()['c'];
$totalU = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$totalPed = $conn->query("SELECT COUNT(*) as c FROM pedidos")->fetch_assoc()['c'];
?>
<h2 class="text-danger mb-4">Painel Administrativo</h2>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card bg-secondary text-light p-3">
      <h6>Produtos</h6>
      <h3><?= $totalP ?></h3>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-secondary text-light p-3">
      <h6>Usuários</h6>
      <h3><?= $totalU ?></h3>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-secondary text-light p-3">
      <h6>Pedidos</h6>
      <h3><?= $totalPed ?></h3>
    </div>
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <a class="btn btn-danger" href="products.php">Gerenciar produtos</a>
  <a class="btn btn-outline-light" href="orders.php">Ver pedidos</a>
</div>
<?php include __DIR__ . '/../inc/footer.php'; ?>