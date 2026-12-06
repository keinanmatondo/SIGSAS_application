<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/bootstrap.php';

$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    verify_csrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    $password = (string)($_POST['password'] ?? '');

    if ($name === '' || !$email || strlen($password) < 12) {
        $message = 'Renseignez un nom, une adresse e-mail valide et un mot de passe d’au moins 12 caractères.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
        $adminId = (int)$pdo->lastInsertId();
        audit($pdo, $adminId, 'initial_admin_created', 'user', $adminId);
        $count = 1;
        $message = 'Compte administrateur créé. Supprimez maintenant public/install.php, puis connectez-vous.';
    }
}
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Installation SIGSAS</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><main class="auth-card">
<div class="brand-mark">S</div><p class="eyebrow">Installation initiale</p><h1>Créer l’administrateur</h1>
<?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
<?php if ($count > 0): ?>
<p>Un compte existe déjà. Pour votre sécurité, cet installateur est désactivé.</p>
<a class="button" href="index.php?page=login">Aller à la connexion</a>
<?php else: ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Nom complet<input name="full_name" required maxlength="150"></label>
<label>Adresse e-mail<input type="email" name="email" required maxlength="190"></label>
<label>Mot de passe (12 caractères minimum)<input type="password" name="password" required minlength="12" autocomplete="new-password"></label>
<button class="button" type="submit">Créer le compte administrateur</button>
</form>
<?php endif; ?>
</main></body></html>
