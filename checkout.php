<?php
require 'inc/db.php';
require 'auth.php';
require_login();
include 'inc/header.php';

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
  echo '<div class="alert alert-warning">Carrinho vazio.</div>';
  include 'inc/footer.php';
  exit;
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$types = str_repeat('i', count($ids));
$stmt = $conn->prepare("SELECT id,preco FROM pecas WHERE id IN ($placeholders)");
$stmt->bind_param($types, ...$ids);
$stmt->execute();
$res = $stmt->get_result();
$total = 0;
while($r = $res->fetch_assoc()){
    $total += $r['preco'] * $cart[$r['id']];
}

// PIX simulado
$pix_key = "chave-pix-simulada@velocity.com";
$pix_code = "00020126330014BR.GOV.BCB.PIX0136SIMULACAO-TRABALHO-VELOCITY5204000053039865404" . str_pad(number_format($total,2,'',''), 4, "0");
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metodo = $_POST['metodo'] ?? 'pix';
    $status = 'aguardando_pagamento';
    $user_id = $_SESSION['user']['id'];

    $card_holder = null;
    $card_last4 = null;
    $payment_info = null;

    if ($metodo === 'cartao') {
        $card_holder = $_POST['card_holder'] ?? '';
        $card_number = preg_replace('/\\D/', '', $_POST['card_number'] ?? '');
        $card_expiry = $_POST['card_expiry'] ?? '';
        $card_cvv = $_POST['card_cvv'] ?? '';
        if (strlen($card_number) < 8) $errors[] = "Número de cartão inválido (simulação).";
        if (!$card_holder) $errors[] = "Nome do titular obrigatório.";
        if (!$card_expiry) $errors[] = "Validade obrigatória.";
        if (!$card_cvv) $errors[] = "CVV obrigatório.";
        $card_last4 = substr($card_number, -4);
        $payment_info = "TITULAR: $card_holder | FINAL: $card_last4 | VAL: $card_expiry (dados fictícios)";
    } else {
        $payment_info = "PIX enviado (simulado) - código: $pix_code";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO pedidos (user_id,total,metodo_pagamento,status,payment_info) VALUES (?,?,?,?,?)");
        $stmt->bind_param('idsss',$user_id,$total,$metodo,$status,$payment_info);
        $stmt->execute();
        $pedido_id = $stmt->insert_id;

        foreach($cart as $pid=>$qty){
            $pstmt = $conn->prepare("SELECT preco FROM pecas WHERE id=?");
            $pstmt->bind_param('i',$pid);
            $pstmt->execute();
            $price = $pstmt->get_result()->fetch_assoc()['preco'];
            $it = $conn->prepare("INSERT INTO pedido_items (pedido_id,peca_id,quantidade,preco_unit) VALUES (?,?,?,?)");
            $it->bind_param('iiid',$pedido_id,$pid,$qty,$price);
            $it->execute();
        }
        $_SESSION['cart'] = [];
        echo '<div class="alert alert-success">Pedido criado! Número: '.$pedido_id.'. Pagamento marcado como EM ANÁLISE (simulação).</div>';
        include 'inc/footer.php';
        exit;
    }
}
?>
<h2 class="text-danger">Checkout</h2>
<p>Total do pedido: <strong>R$ <?= number_format($total,2,',','.') ?></strong></p>

<?php foreach($errors as $e): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<form method="post" class="row g-4">
  <div class="col-md-6">
    <h5>Método de pagamento</h5>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="metodo" id="mPix" value="pix" checked onclick="togglePayment('pix')">
      <label class="form-check-label" for="mPix">PIX (simulado)</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="metodo" id="mCard" value="cartao" onclick="togglePayment('cartao')">
      <label class="form-check-label" for="mCard">Cartão de crédito (simulado)</label>
    </div>

    <div id="pixBox" class="mt-3 border rounded p-3 bg-white">
      <h6>Pagamento via PIX (simulação)</h6>
      <p class="small mb-1">Use a chave abaixo como se fosse um pagamento real:</p>
      <p><strong>Chave PIX:</strong> <?= htmlspecialchars($pix_key) ?></p>
      <p class="small mb-1">Código copia-e-cola (falso, para fins acadêmicos):</p>
      <textarea class="form-control small" rows="3" readonly><?= htmlspecialchars($pix_code) ?></textarea>
    </div>

    <div id="cardBox" class="mt-3 border rounded p-3 bg-white d-none">
      <h6>Dados do cartão (simulação)</h6>
      <div class="mb-2">
        <label class="form-label small">Nome impresso no cartão</label>
        <input type="text" name="card_holder" class="form-control">
      </div>
      <div class="mb-2">
        <label class="form-label small">Número do cartão</label>
        <input type="text" name="card_number" class="form-control" placeholder="0000 0000 0000 0000">
      </div>
      <div class="row">
        <div class="col-6 mb-2">
          <label class="form-label small">Validade</label>
          <input type="text" name="card_expiry" class="form-control" placeholder="MM/AA">
        </div>
        <div class="col-6 mb-2">
          <label class="form-label small">CVV</label>
          <input type="password" name="card_cvv" class="form-control" placeholder="***">
        </div>
      </div>
      <p class="small text-muted mb-0">Nenhum dado é enviado para operadoras. Tudo é apenas simulação para o trabalho.</p>
    </div>
  </div>

  <div class="col-md-6">
    <h5>Resumo (simulado)</h5>
    <p class="small">Ao confirmar o pagamento, um pedido será criado com status <strong>"em análise"</strong>. No painel admin, você pode marcar como <strong>Pago</strong> ou <strong>Recusado</strong> manualmente.</p>
    <button class="btn btn-success mt-3">Confirmar pagamento (simulado)</button>
  </div>
</form>

<script>
function togglePayment(type){
  document.getElementById('pixBox').classList.toggle('d-none', type !== 'pix');
  document.getElementById('cardBox').classList.toggle('d-none', type !== 'cartao');
}

document.getElementById("cart-count").textContent = "0";
document.getElementById("cart-count").classList.remove("show");
</script>


<?php include 'inc/footer.php'; ?>