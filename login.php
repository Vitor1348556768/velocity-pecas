<?php
require 'inc/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email']; $senha = $_POST['senha'];
    $stmt = $conn->prepare("SELECT id,nome,senha,role FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['user'] = ['id'=>$user['id'],'nome'=>$user['nome'],'role'=>$user['role'],'email'=>$email];
            header('Location: index.php'); exit;
        } else $errors[] = 'Senha incorreta';
    } else $errors[] = 'Usuário não encontrado';
}
include 'inc/header.php';
?>
<h2>Entrar</h2>
<?php foreach($errors as $e) echo "<div class='alert alert-danger'>$e</div>"; ?>
<form method="post" class="w-50">
  <input name="email" type="email" class="form-control mb-2" placeholder="E-mail" required>
  <input name="senha" type="password" class="form-control mb-3" placeholder="Senha" required>
  <button class="btn btn-danger">Entrar</button>
</form>
<?php include 'inc/footer.php'; ?>