<?php
require 'inc/db.php';
require 'auth.php';
include 'inc/header.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($action === 'add' && $id) {
        $qty = isset($_GET['qty']) ? max(1, intval($_GET['qty'])) : 1;
$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    }
    elseif ($action === 'remove' && $id) {
        unset($_SESSION['cart'][$id]);
    }
    elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
    }
    elseif ($action === 'count') {
        // somente retorna contagem
    }

    // 🔥 Agora retorna JSON SOMENTE se for AJAX
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {

        header('Content-Type: application/json');
        echo json_encode(['count' => array_sum($_SESSION['cart'])]);
        exit;
    }

    // Se NÃO for AJAX → redireciona normalmente
    header('Location: /velocity/cart.php');
    exit;
}


$cart = $_SESSION['cart'];
$items = [];
$total = 0.0;
if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $stmt = $conn->prepare("SELECT id,nome,preco,imagem FROM pecas WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $qty = $cart[$row['id']];
        $row['qty'] = $qty;
        $row['subtotal'] = $qty * $row['preco'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}
?>
<h2 class="text-danger">Carrinho</h2>
<?php if (empty($items)): ?>
  <div class="alert alert-secondary">Seu carrinho está vazio.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead><tr><th>Produto</th><th>Preço</th><th>Qtd</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
        <?php foreach($items as $it): ?>
          <tr>
            <td><?= htmlspecialchars($it['nome']) ?></td>
            <td>R$ <?= number_format($it['preco'],2,',','.') ?></td>
            <td><?= $it['qty'] ?></td>
            <td>R$ <?= number_format($it['subtotal'],2,',','.') ?></td>
            <td><a class="btn btn-sm btn-outline-light" href="/velocity/cart.php?action=remove&id=<?= $it['id'] ?>">Remover</a></td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="3" class="text-end"><strong>Total:</strong></td>
          <td colspan="2"><strong>R$ <?= number_format($total,2,',','.') ?></strong></td>
        </tr>
      </tbody>
    </table>
  </div>
  <div class="d-flex gap-2">
    <a href="/velocity/checkout.php" class="btn btn-success">Prosseguir para pagamento</a>
    <a href="/velocity/cart.php?action=clear" class="btn btn-outline-light">Limpar Carrinho</a>
  </div>
<?php endif; ?>
<?php include 'inc/footer.php'; ?>
