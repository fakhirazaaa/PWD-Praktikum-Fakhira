<?php
// HALAMAN B: khusus user level 1 (lihat & cari koleksi)
require 'koneksi.php';
Auth::cekLogin();

if (Auth::level() !== 1) {
    header('Location: index.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$cari = '%' . $q . '%';
$stmt = $db->prepare("SELECT * FROM koleksi WHERE judul LIKE ? OR penulis LIKE ? ORDER BY id DESC");
$stmt->bind_param('ss', $cari, $cari);
$stmt->execute();
$hasil = $stmt->get_result();

$ringkas = $db->query("SELECT COUNT(*) AS judul, COALESCE(SUM(stok),0) AS total, COALESCE(SUM(stok=0),0) AS habis FROM koleksi")->fetch_assoc();

tampil_atas('Katalog Buku - Halaman B');
?>
<?php if (!empty($_GET['pesan'])): ?>
  <div class="pesan"><?= e($_GET['pesan']) ?></div>
<?php endif; ?>

<div class="stats">
  <div class="stat"><b><?= $ringkas['judul'] ?></b><span>Judul buku</span></div>
  <div class="stat"><b><?= $ringkas['total'] ?></b><span>Total eksemplar</span></div>
  <div class="stat"><b><?= $ringkas['habis'] ?></b><span>Stok habis</span></div>
</div>

<div class="panel">
  <h2>Katalog buku (Halaman B)</h2>
  <form class="bar" method="get">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau penulis">
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="tablebox">
  <table>
    <thead><tr><th>Buku</th><th>Edisi</th><th>Stok</th></tr></thead>
    <tbody>
    <?php if ($hasil->num_rows === 0): ?>
      <tr><td colspan="3" class="empty">Belum ada buku yang cocok.</td></tr>
    <?php endif; ?>
    <?php while ($b = $hasil->fetch_assoc()): ?>
      <tr>
        <td><strong><?= e($b['judul']) ?></strong><div class="sub"><?= e($b['penulis']) ?></div></td>
        <td><?= e($b['edisi'] ?: '-') ?></td>
        <td>
          <?= (int)$b['stok'] ?>
          <?php if ($b['stok'] == 0): ?><div class="low">Stok habis</div>
          <?php elseif ($b['stok'] <= 2): ?><div class="low">Stok menipis</div><?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  </div>
</div>
<?php tampil_bawah(); ?>
