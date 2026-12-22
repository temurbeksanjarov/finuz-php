<?php
require_once "Auth.php";

if (isset($_GET["logout"])) {
    Auth::logout();
    header("Location: index.php");
    exit;
}

$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
        $error = "CSRF xavfsizlik tekshiruvidan o‘tmadi!";
    } else {
        $user = trim($_POST["username"] ?? "");
        $pass = $_POST["password"] ?? "";
        if (Auth::login($user, $pass)) {
            $_SESSION["flash_success"] = "Administrator sifatida tizimga muvaffaqiyatli kirdingiz!";
            header("Location: index.php");
            exit;
        } else {
            $error = "Login yoki parol noto‘g‘ri! (Sinov uchun: admin / admin123)";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head><meta charset="UTF-8"><title>Admin kirish</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Administrator tizimiga kirish</h1><nav><a href="index.php">← Bosh sahifaga</a></nav></header>
<div class="container"><div class="form-box">
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
    <div class="form-group"><label>Login:</label><input type="text" name="username" placeholder="admin" required></div>
    <div class="form-group"><label>Parol:</label><input type="password" name="password" placeholder="admin123" required></div>
    <button type="submit" class="btn btn-add">Kirish</button>
</form>
<p style="margin-top:15px; color:#64748b; font-size:15px;">Sinov uchun login: <b>admin</b> | parol: <b>admin123</b></p>
</div></div></body></html>