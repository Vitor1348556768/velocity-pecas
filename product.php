<?php
require 'inc/db.php';
include 'inc/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM pecas WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();

if (!$p) {
  echo '<div class="alert alert-danger">Produto não encontrado.</div>';
  include 'inc/footer.php';
  exit;
}
?>
<div class="row g-4">
  <div class="col-md-6">
    <div class="bg-white rounded shadow-sm p-3 h-100 d-flex align-items-center justify-content-center">
      <img src="<?= htmlspecialchars($p['imagem'] ?: '/velocity/assets/img/placeholder.png') ?>"
           alt="Imagem da peça"
           class="img-fluid"
           style="object-fit:contain;max-height:320px;">
    </div>
  </div>
  <div class="col-md-6">
    <h2 class="text-danger mb-1"><?= htmlspecialchars($p['nome']) ?></h2>
    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($p['categoria']) ?></span>
    <p class="lead">R$ <?= number_format($p['preco'], 2, ',', '.') ?></p>
    <p><?= nl2br(htmlspecialchars($p['descricao'])) ?></p>
    <div class="mt-3">
      <label class="form-label small">Quantidade</label>
      <input id="qty" type="number" value="1" min="1" class="form-control w-25 d-inline-block me-2">
<button id="btn-cart-<?= $p['id'] ?>" 
        type="button" 
        class="btn btn-danger" 
        onclick="addToCart(<?= $p['id'] ?>); showPopup('Produto adicionado ao carrinho!')">
   Adicionar ao carrinho
</button>
</button>
<div id="cartPopupContainer"></div>
<audio id="cartSound" src="/velocity/assets/audio/sucesso.mp3" preload="auto"></audio>

    </div>
  </div>
</div>
<style>
/* ======== ESTILO AUTOMOTIVO — exclusivo desta página ======== */

body {
  background: linear-gradient(180deg, #111 0%, #1b1b1b 100%);
}

/* Título do produto */
h2.text-danger {
  font-size: 2.2rem;
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 1.3px;
  color: #d30000 !important;
}

/* Categoria */
.badge.bg-secondary {
  background: #3e3e3e !important;
  border: 1px solid #555;
  padding: 7px 12px;
  font-weight: 650;
}

/* Preço (sem glow) */
.lead {
  font-size: 2rem;
  font-weight: 900;
  color: #ff1d1d;
}

/* Imagem SEM brilho */
.col-md-6 img {
  transition: transform .35s ease;
}
.col-md-6 img:hover {
  transform: scale(1.07);
}

/* Descrição com cor mais nítida */
.col-md-6 p {
  color: #e3e3e3 !important;
  font-size: 1.05rem;
  line-height: 1.45;
}

/* Texto "Quantidade" */
.form-label.small {
  color: #e6e6e6 !important;
  font-weight: 600;
  font-size: 0.95rem;
}

/* Campo de quantidade */
#qty {
  border: 2px solid #b10000;
  font-weight: 600;
  color: #111;
}
#qty:focus {
  border-color: #ff0000;
  box-shadow: 0 0 6px rgba(255,0,0,.3);
}

/* Botão Adicionar ao Carrinho */
.btn-danger {
  background: linear-gradient(90deg, #7a0000, #ff2020);
  border: none;
  font-weight: 700;
  font-size: 1.13rem;
  padding: 12px 30px;
  border-radius: 14px;
  transition: .25s ease;
}
.btn-danger:hover {
  transform: translateY(-3px) scale(1.05);
}
.btn-danger:active {
  transform: scale(0.93);
}

/* Animação turbo ao clicar */
.btn-danger.animate {
  animation: turbo .45s ease;
}
@keyframes turbo {
  0% { transform: scale(1); }
  50% { transform: scale(1.15); }
  100% { transform: scale(1); }
}
</style>

<script>
document.getElementById("btn-cart-<?= $p['id'] ?>").addEventListener("click", function() {
    this.classList.add("animate");
    setTimeout(() => this.classList.remove("animate"), 450);
});

</script>
<?php include 'inc/footer.php'; ?>
