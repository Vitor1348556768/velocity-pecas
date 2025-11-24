<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../auth.php';
require_admin();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $desc = $_POST['descricao'];
    $categoria = $_POST['categoria'];
    $estoque = intval($_POST['estoque']);
    $imgPath = '';

    if (!empty($_FILES['imagem']['name'])) {
        $targetDir = __DIR__ . '/../uploads/';
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $newName = 'img_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
        $targetFile = $targetDir.$newName;
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $targetFile)) {
            $imgPath = 'uploads/'.$newName;
        } else {
            $errors[] = 'Falha no upload da imagem.';
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO pecas (nome,descricao,preco,imagem,categoria,estoque) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('ssdssi',$nome,$desc,$preco,$imgPath,$categoria,$estoque);
        if ($stmt->execute()) header('Location: products.php');
        else $errors[] = $conn->error;
    }
}
include __DIR__ . '/../inc/header.php';
?>
<h2>Criar Produto</h2>
<?php foreach($errors as $e) echo "<div class='alert alert-danger'>$e</div>"; ?>
<form method="post" enctype="multipart/form-data" class="w-50">
  <input name="nome" class="form-control mb-2" placeholder="Nome da peça" required>
  <select name="categoria" class="form-select mb-2">
    <option value="Motor">Motor</option>
    <option value="Suspensão">Suspensão</option>
    <option value="Freio">Freio</option>
    <option value="Elétrica">Elétrica</option>
    <option value="Lataria">Lataria</option>
  </select>
  <input name="preco" class="form-control mb-2" placeholder="Preço (ex: 129.90)" required>
  <input name="estoque" class="form-control mb-2" placeholder="Estoque" required>
  <input type="file" name="imagem" class="form-control mb-2">
  <textarea name="descricao" class="form-control mb-3" placeholder="Descrição detalhada"></textarea>
  <button class="btn btn-success">Criar</button>
</form>
<?php include __DIR__ . '/../inc/footer.php'; ?>
