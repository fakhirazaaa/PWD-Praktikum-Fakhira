<?php
require 'koneksi.php';

if (!empty($_SESSION['login']) && isset($_SESSION['level'])) {
    header('Location: ' . Auth::halamanTujuan((int)$_SESSION['level']));
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $auth = new Auth($db);
        $hasil = $auth->login($username, $password);

        if ($hasil['ok']) {
            header('Location: ' . Auth::halamanTujuan($hasil['level']));
            exit;
        }
        $error = $hasil['pesan'];
    }
}

tampil_atas('Masuk');
?>
<?php if (!empty($_GET['pesan'])): ?>
  <div class="pesan"><?= e($_GET['pesan']) ?></div>
<?php endif; ?>

<div class="panel" style="max-width: 440px; margin: 0 auto;">
  <h2>Masuk ke Pustaka Desa</h2>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <div class="form-act">
      <button class="btn primary" type="submit">Masuk</button>
      <a class="btn" href="daftar.php">Daftar</a>
    </div>
  </form>
</div>
<?php tampil_bawah(); ?>