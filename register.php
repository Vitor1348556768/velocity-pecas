<?php
require 'inc/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    if (!$nome || !$email || strlen($senha) < 4) $errors[] = 'Preencha todos os campos. Senha mínima: 4 caracteres.';
    if (empty($errors)) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nome,email,senha) VALUES (?,?,?)");
        $stmt->bind_param('sss',$nome,$email,$hash);
        if ($stmt->execute()) {
            header('Location: login.php');
            exit;
        } else $errors[] = 'Erro ao registrar: ' . $conn->error;
    }
}
include 'inc/header.php';
?>
<h2>Registrar</h2>
<?php foreach($errors as $e) echo "<div class='alert alert-danger'>$e</div>"; ?>
<form method="post" class="w-50">
  <input name="nome" class="form-control mb-2" placeholder="Nome completo" required>
  <input name="email" type="email" class="form-control mb-2" placeholder="E-mail" required>
  <input name="senha" type="password" class="form-control mb-3" placeholder="Senha (min 4 caracteres)" required>
  <button class="btn btn-danger">Criar conta</button>
</form>
<?php include 'inc/footer.php'; ?>