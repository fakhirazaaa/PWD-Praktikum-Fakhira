<?php
// Class OOP untuk multi-level user login & session
class Auth
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function login(string $username, string $password): array
    {
        $stmt = $this->db->prepare("SELECT id, username, password, level FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user || !password_verify($password, $user['password'])) {
            return ['ok' => false, 'pesan' => 'Username atau password salah.'];
        }

        session_regenerate_id(true);
        $_SESSION['login']    = true;
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['level']    = (int) $user['level'];

        return ['ok' => true, 'level' => (int) $user['level']];
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function cekLogin(): void
    {
        if (empty($_SESSION['login']) || !isset($_SESSION['level'])) {
            header('Location: login.php?pesan=' . urlencode('Silakan login terlebih dahulu.'));
            exit;
        }
    }

    public static function level(): int
    {
        return (int) ($_SESSION['level'] ?? -1);
    }

    public static function halamanTujuan(int $level): string
    {
        // level 0 -> Halaman A (index.php), level 1 -> Halaman B (halaman_b.php)
        return $level === 0 ? 'index.php' : 'halaman_b.php';
    }

    public static function wajibAdmin(): void
    {
        self::cekLogin();
        if (self::level() !== 0) {
            header('Location: halaman_b.php?pesan=' . urlencode('Akses khusus admin (level 0).'));
            exit;
        }
    }
}
