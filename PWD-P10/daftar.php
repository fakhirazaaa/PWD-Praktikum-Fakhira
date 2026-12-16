<?php
require 'koneksi.php';

if (!empty($_SESSION['login']) && isset($_SESSION['level'])) {
    header('Location: ' . Auth::halamanTujuan((int)$_SESSION['level']));
    exit;
}

$error = '';
$username = '';
$level = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $level    = (int) ($_POST['level'] ?? 1);

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (!in_array($level, [0, 1], true)) {
        $error = 'Level tidak valid.';
    } else {
        $cek = $db->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $cek->bind_param('s', $username);
        $cek->execute();

        if ($cek->get_result()->num_rows > 0) {
            $error = 'Username sudah terdaftar, silakan pakai username lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (username, password, level) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $username, $hash, $level);
            $stmt->execute();

            header('Location: login.php?pesan=' . urlencode("Akun '$username' berhasil dibuat. Silakan masuk."));
            exit;
        }
    }
}

tampil_atas('Daftar Akun');
?>
<div class="panel" style="max-width: 440px; margin: 0 auto;">
  <h2>Daftar Akun Baru</h2>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <label for="level">Level</label>
    <select id="level" name="level" style="width:100%; font:inherit; padding:9px 11px; border:1px solid var(--line); border-radius:4px;">
      <option value="0" <?= $level === 0 ? 'selected' : '' ?>>admin</option>
      <option value="1" <?= $level === 1 ? 'selected' : '' ?>>user</option>
    </select>

    <div class="form-act">
      <button class="btn primary" type="submit">Daftar</button>
      <a class="btn" href="login.php">Kembali ke Masuk</a>
    </div>
  </form>
</div>
<?php tampil_bawah(); ?>