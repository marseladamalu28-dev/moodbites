<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
require_once __DIR__ . '/config.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Silakan muat ulang halaman.');
    }
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!user()) {
        flash('Silakan masuk terlebih dahulu untuk mengakses catatan pribadimu.', 'err');
        header('Location: login.php');
        exit;
    }
}
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function all_moods(): array {
    return db()->query('SELECT m.*, (SELECT COUNT(*) FROM rekomendasi r WHERE r.mood_id = m.id) AS rec_count FROM moods m ORDER BY m.id')->fetchAll();
}
function current_page(): string {
    return basename($_SERVER['PHP_SELF'] ?? 'index.php');
}
function nav_active(array $pages): string {
    return in_array(current_page(), $pages, true) ? ' active' : '';
}
function user_initials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    if (!$parts || $parts[0] === '') return 'U';
    $first = mb_substr($parts[0], 0, 1);
    $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : mb_substr($parts[0], 1, 1);
    return mb_strtoupper($first . $second);
}
function item_emoji(string $name, string $jenis = 'makanan'): string {
    $n = mb_strtolower($name);
    $map = [
        'es krim' => '🍦', 'pizza' => '🍕', 'boba' => '🧋', 'bubble tea' => '🧋',
        'kelapa' => '🥥', 'salad buah' => '🍓', 'alpukat' => '🥑', 'salad' => '🥗',
        'bubur kacang' => '🥣', 'bubur' => '🍲', 'cokelat panas' => '☕', 'cokelat hitam' => '🍫',
        'cokelat' => '🍫', 'mi kuah' => '🍜', 'mi goreng' => '🍝', 'seblak' => '🌶️',
        'teh' => '🍵', 'wedang' => '🫖', 'jahe' => '🫖', 'pisang' => '🍌',
        'oatmeal' => '🥣', 'nasi' => '🍛', 'smoothie' => '🥤', 'telur' => '🍳',
        'roti' => '🍞', 'kopi' => '☕', 'jeruk' => '🍊', 'rujak' => '🥭',
        'takoyaki' => '🐙', 'sushi' => '🍣', 'kimbap' => '🍙', 'keripik' => '🥨',
        'susu' => '🥛', 'sup' => '🥣',
    ];
    foreach ($map as $kw => $emo) {
        if (str_contains($n, $kw)) return $emo;
    }
    return $jenis === 'minuman' ? '🥤' : '🍽️';
}
