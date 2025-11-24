<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../auth.php';
require_admin();
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM pecas WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome']; $preco = $_POST['preco']; $desc = $_POST['descricao']; $categoria = $_POST['categoria']; $estoque = intval($_POST['estoque']);
    $imgPath = $p['imagem'];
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
        $u = $conn->prepare("UPDATE pecas SET nome=?, descricao=?, preco=?, imagem=?, categoria=?, estoque=? WHERE id=?");
        $u->bind_param('ssdssii',$nome,$desc,$preco,$imgPath,$categoria,$estoque,$id);
        if ($u->execute()) header('Location: products.php');
        else $errors[] = $conn->error;
    }
}
include __DIR__ . '/../inc/header.php';
?>
<h2>Editar Produto</h2>
<?php foreach($errors as $e) echo "<div class='alert alert-danger'>$e</div>"; ?>
<form method="post" enctype="multipart/form-data" class="w-50">
  <input name="nome" value="<?= htmlspecialchars($p['nome']) ?>" class="form-control mb-2" required>
  <select name="categoria" class="form-select mb-2">
    <?php
      $cats = ['Motor','Suspensão','Freio','Elétrica','Lataria'];
      foreach($cats as $c){
        $sel = $p['categoria']===$c ? 'selected' : '';
        echo "<option $sel value=\"$c\">$c</option>";
      }
    ?>
  </select>
  <input name="preco" value="<?= $p['preco'] ?>" class="form-control mb-2" required>
  <input name="estoque" value="<?= $p['estoque'] ?>" class="form-control mb-2" required>
  <input type="file" name="imagem" class="form-control mb-2">
  <?php if ($p['imagem']): ?>
    <p class="small">Imagem atual: <?= htmlspecialchars($p['imagem']) ?></p>
  <?php endif; ?>
  <textarea name="descricao" class="form-control mb-3"><?= htmlspecialchars($p['descricao']) ?></textarea>
  <button class="btn btn-success">Salvar</button>
</form>
<?php include __DIR__ . '/../inc/footer.php'; ?>
