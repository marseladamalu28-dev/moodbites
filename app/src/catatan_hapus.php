<?php
require_once __DIR__ . '/helpers.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('DELETE FROM catatan WHERE id = ? AND user_id = ?');
    $st->execute([(int)($_POST['id'] ?? 0), user()['id']]);
    if ($st->rowCount() > 0) {
        flash('Catatan berhasil dihapus.');
    } else {
        flash('Catatan tidak ditemukan.', 'err');
    }
}
header('Location: catatan.php');
exit;
