<?php
require 'inc/db.php';
include 'inc/header.php';

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$categoria = isset($_GET['categoria']) ? $conn->real_escape_string($_GET['categoria']) : '';

$sql = "SELECT * FROM pecas WHERE 1=1";
if ($q) {
    $sql .= " AND nome LIKE '%$q%'";
}
if ($categoria) {
    $sql .= " AND categoria = '$categoria'";
}
$sql .= " ORDER BY criado_em DESC";

$res = $conn->query($sql);
?>
<div class="row mb-3">
  <div class="col">
    <h2 class="text-danger">Catálogo de peças</h2>
    <p class="text-muted">Filtre por categoria ou busque pelo nome da peça.</p>
  </div>
</div>
<div class="row g-4">
<?php while ($p = $res->fetch_assoc()): ?>
  <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card card-product h-100 shadow-sm">
      <div class="ratio ratio-4x3 bg-light d-flex align-items-center justify-content-center">
        <img src="<?= htmlspecialchars($p['imagem'] ?: '/velocity/assets/img/placeholder.png') ?>" 
             alt="Imagem da peça"
             class="img-fluid p-2"
             style="object-fit:contain;max-height:180px;">
      </div>
      <div class="card-body d-flex flex-column">
        <span class="badge bg-secondary mb-2"><?= htmlspecialchars($p['categoria']) ?></span>
        <h5 class="card-title"><?= htmlspecialchars($p['nome']) ?></h5>
        <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($p['descricao']) ?></p>

        <div class="price-area text-center mb-2">
          <strong class="text-danger">
            R$ <?= number_format($p['preco'], 2, ',', '.') ?>
          </strong>
        </div>

        <div class="card-btn mb-2 d-flex justify-content-center">
          <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-dark">Detalhes</a>
         <button id="btn-cart-<?= $p['id'] ?>" 
        type="button" 
        class="btn btn-danger" 
        onclick="addToCart(<?= $p['id'] ?>); showPopup('Produto adicionado ao carrinho!')">
  🛒 Carrinho
</button>
        </div>

      </div>
    </div>
  </div>
<?php endwhile; ?>
<?php if ($res->num_rows === 0): ?>
  <div class="col-12">
    <div class="alert alert-secondary">Nenhuma peça encontrada.</div>
  </div>
<?php endif; ?>
</div>
<?php include 'inc/footer.php'; ?>