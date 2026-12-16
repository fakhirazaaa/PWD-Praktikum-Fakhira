<?php
require 'koneksi.php';

$auth = new Auth($db);
$auth->logout();

header('Location: login.php?pesan=' . urlencode('Anda telah keluar.'));
exit;
