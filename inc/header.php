<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Velocity Peças</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/velocity/assets/css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand text-danger fw-bold" href="/velocity/index.php">Velocity Peças</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <form class="d-flex ms-3" action="/velocity/index.php" method="get">
        <input name="q" class="form-control me-2" type="search" placeholder="Buscar peça..." aria-label="Search">
      </form>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/velocity/suporte.php">Suporte</a></li>
<li class="nav-item position-relative">
  <a class="nav-link position-relative" href="/velocity/cart.php">
  Carrinho
  <span id="cart-count" class="cart-count-badge"></span>
</a>
</li>        
<?php if (!empty($_SESSION['user'])): ?>
          <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/velocity/admin/dashboard.php">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="/velocity/logout.php">Sair (<?= htmlspecialchars($_SESSION['user']['nome']) ?>)</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/velocity/login.php">Entrar</a></li>
          <li class="nav-item"><a class="nav-link" href="/velocity/register.php">Registrar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="bg-dark text-light py-2 small">
  <div class="container d-flex flex-wrap justify-content-between align-items-center">
    <span class="text-light">A linha completa FIAT que você procura, com peças selecionadas para máxima performance e durabilidade.</span>
    <span class="categories-bar">
      Categorias:
      <a href="/velocity/index.php?categoria=Motor">Motor</a>
      <a href="/velocity/index.php?categoria=Suspensão">Suspensão</a>
      <a href="/velocity/index.php?categoria=Freio">Freio</a>
      <a href="/velocity/index.php?categoria=Elétrica">Elétrica</a>
      <a href="/velocity/index.php?categoria=Lataria">Lataria</a>
    </span>
  </div>
</div>

<main class="container my-4">