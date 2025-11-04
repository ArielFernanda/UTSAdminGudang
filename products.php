<?php
// products.php - Kelola Produk (CRUD sederhana)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';
require_login();
$user = current_user($pdo);

// messages
$flash = '';

// action handler
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = $_POST['form'] ?? '';

    if ($form === 'create') {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;

        $stmt = $pdo->prepare('INSERT INTO products (name, description, price, stock, created_by) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $desc, $price, $stock, $user['id']]);
        $flash = 'Produk berhasil ditambahkan.';
        // redirect agar refresh tidak mengirim POST dua kali
        header('Location: products.php'); exit;
    }

    if ($form === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;

        $stmt = $pdo->prepare('UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?');
        $stmt->execute([$name, $desc, $price, $stock, $id]);
        $flash = 'Produk berhasil diperbarui.';
        header('Location: products.php'); exit;
    }
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('DELETE FROM products WHERE id=?');
    $stmt->execute([$id]);
    // simple redirect after delete
    header('Location: products.php'); exit;
}

// fetch products
$stmt = $pdo->query('SELECT p.*, u.email as creator FROM products p LEFT JOIN users u ON p.created_by = u.id ORDER BY p.id DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// if editing, load product
$editing = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $s = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $s->execute([$id]);
    $editing = $s->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Kelola Produk</title>
  <style>
    body{font-family:Arial, sans-serif;padding:18px}
    .container{max-width:980px;margin:0 auto}
    table{width:100%;border-collapse:collapse;margin-top:12px}
    table,th,td{border:1px solid #ccc}
    th,td{padding:8px;text-align:left}
    form{margin-top:12px;margin-bottom:12px}
    .muted{color:#666;font-size:13px}
    .btn{padding:8px 12px;border-radius:6px;border:0;background:#0ea5a4;color:white;cursor:pointer}
    .btn-danger{background:#ef4444}
    .msg{padding:8px;background:#e6fffa;border:1px solid #bdece8;margin-bottom:12px}
    .topbar{display:flex;justify-content:space-between;align-items:center}
  </style>
  <script>
    function confirmDelete(id){
      if(confirm('Hapus produk ini?')) location.href='products.php?action=delete&id='+id;
    }
  </script>
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div>
        <h2>Kelola Produk</h2>
        <div class="muted">User: <?= htmlspecialchars($user['email']) ?></div>
      </div>
      <div>
        <a href="dashboard.php">← Dashboard</a> | 
        <a href="logout.php">Logout</a>
      </div>
    </div>

    <?php if($flash): ?>
      <div class="msg"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <!-- Form tambah / edit -->
    <?php if ($editing): ?>
      <h3>Edit Produk (ID: <?=htmlspecialchars($editing['id'])?>)</h3>
      <form method="post">
        <input type="hidden" name="form" value="update">
        <input type="hidden" name="id" value="<?=htmlspecialchars($editing['id'])?>">
        <label>Nama<br><input type="text" name="name" value="<?=htmlspecialchars($editing['name'])?>" required style="width:100%"></label><br><br>
        <label>Deskripsi<br><textarea name="description" style="width:100%"><?=htmlspecialchars($editing['description'])?></textarea></label><br><br>
        <label>Harga<br><input type="number" step="0.01" name="price" value="<?=htmlspecialchars($editing['price'])?>" required></label><br><br>
        <label>Stok<br><input type="number" name="stock" value="<?=htmlspecialchars($editing['stock'])?>" required></label><br><br>
        <button class="btn" type="submit">Update</button>
        <a href="products.php" style="margin-left:12px">Batal</a>
      </form>
    <?php else: ?>
      <h3>Tambah Produk Baru</h3>
      <form method="post">
        <input type="hidden" name="form" value="create">
        <label>Nama<br><input type="text" name="name" required style="width:100%"></label><br><br>
        <label>Deskripsi<br><textarea name="description" style="width:100%"></textarea></label><br><br>
        <label>Harga<br><input type="number" step="0.01" name="price" required></label><br><br>
        <label>Stok<br><input type="number" name="stock" required></label><br><br>
        <button class="btn" type="submit">Simpan</button>
      </form>
    <?php endif; ?>

    <!-- Tabel produk -->
    <h3>Daftar Produk</h3>
    <table>
      <thead>
        <tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Harga</th><th>Stok</th><th>Pembuat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if(empty($products)): ?>
          <tr><td colspan="7" class="muted">Belum ada produk.</td></tr>
        <?php else: ?>
          <?php foreach($products as $p): ?>
            <tr>
              <td><?=htmlspecialchars($p['id'])?></td>
              <td><?=htmlspecialchars($p['name'])?></td>
              <td><?=nl2br(htmlspecialchars($p['description']))?></td>
              <td><?=htmlspecialchars($p['price'])?></td>
              <td><?=htmlspecialchars($p['stock'])?></td>
              <td><?=htmlspecialchars($p['creator'] ?? '-')?></td>
              <td>
                <a href="products.php?action=edit&id=<?=htmlspecialchars($p['id'])?>">Edit</a> |
                <a href="javascript:void(0)" onclick="confirmDelete(<?=htmlspecialchars($p['id'])?>)" style="color:#b91c1c">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
