</main>
<footer class="footer-velocity bg-dark text-light mt-5 pt-4 pb-3">
  <div class="container">
    <div class="row gy-3">
      <div class="col-md-4">
        <h5 class="text-danger">Velocity Peças</h5>
        <p class="small mb-0">Projeto acadêmico de e-commerce com PHP + MySQL, pagamentos simulados (PIX e Cartão).</p>
      </div>
      <div class="col-md-4">
        <h6>Contato</h6>
        <p class="small mb-1">Suporte ao cliente:</p>
        <p class="small mb-0">📧 suporte@velocity.com<br>📱 (11) 90000-0000</p>
      </div>
      <div class="col-md-4">
        <h6>Atalhos</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="/velocity/suporte.php" class="link-light">Suporte</a></li>
          <li><a href="/velocity/login.php" class="link-light">Área do cliente</a></li>
          <li><a href="/velocity/admin/dashboard.php" class="link-light">Painel Admin</a></li>
        </ul>
      </div>
    </div>
    <hr class="border-secondary mt-3 mb-2">
    <div class="d-flex justify-content-between small">
      <span>© <?= date('Y') ?> Velocity Peças</span>
      <span>Uso educacional - pagamentos fictícios</span>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/velocity/assets/js/app.js"></script>
<div id="cartPopupContainer"></div>

<audio id="cartSound" src="/velocity/assets/audio/sucesso.mp3" preload="auto" ></audio>


<script>
function showPopup(msg = "Produto adicionado ao carrinho!") {
    const container = document.getElementById("cartPopupContainer");

    const popup = document.createElement("div");
    popup.classList.add("popup-item");
    popup.innerHTML = `<span class="icon">✔</span> ${msg}`;

    container.appendChild(popup);

    // 🔊 som
    const sound = document.getElementById("cartSound");
    if (sound) {
        sound.muted = false;
        sound.currentTime = 0;
        sound.play().catch(() => {});
    }

    // animação
    setTimeout(() => popup.classList.add("show"), 20);
    setTimeout(() => {
        popup.classList.remove("show");
        setTimeout(() => popup.remove(), 350);
    }, 2000);
}

document.addEventListener("click", () => {
    const s = document.getElementById("cartSound");
    if (s && s.muted) {
        s.muted = false;
        s.volume = 1;
        s.play().catch(() => {});
    }
}, { once: true });

</script>

</body>
</html>
