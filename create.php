<?php
require_once "Auth.php";
require_once "Database.php";
require_once "News.php";

Auth::requireAdmin();
$db = (new Database())->getConnection();
$newsObj = new News($db);

$errors = [];
$sarlavha = "";
$toifa = "Iqtisodiyot";
$sana = date("Y-m-d");
$matn = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
        $errors[] = "CSRF token xatosi! Sahifani yangilab qayta urining.";
    } else {
        $sarlavha = $_POST["sarlavha"] ?? "";
        $toifa = $_POST["toifa"] ?? "";
        $sana = $_POST["sana"] ?? "";
        $matn = $_POST["matn"] ?? "";

        $errors = News::validate($sarlavha, $toifa, $matn, $sana);
        if (empty($errors)) {
            if ($newsObj->create($sarlavha, $toifa, $matn, $sana)) {
                $_SESSION["flash_success"] = "Yangi yangilik bazaga muvaffaqiyatli qo‘shildi!";
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Ma’lumotni bazaga saqlashda xatolik yuz berdi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head><meta charset="UTF-8"><title>Yangilik qo‘shish</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Yangi yangilik qo‘shish</h1><nav><a href="index.php">← Orqaga</a></nav></header>
<div class="container"><div class="form-box">
<?php if (!empty($errors)): ?>
    <div class="alert alert-error"><ul style="margin-left:20px;">
    <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="POST" novalidate>
    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
    <div class="form-group"><label>Sarlavha (kamida 5 ta belgi):</label><input type="text" name="sarlavha" value="<?= htmlspecialchars($sarlavha) ?>"></div>
    <div class="form-group"><label>Toifa:</label><select name="toifa">
        <?php foreach (News::$allowedCategories as $t): ?>
            <option value="<?= $t ?>" <?= $toifa === $t ? "selected" : "" ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Sana:</label><input type="date" name="sana" value="<?= htmlspecialchars($sana) ?>"></div>
    <div class="form-group"><label>Matn (10 dan 2000 belgigacha):</label><textarea name="matn" rows="5"><?= htmlspecialchars($matn) ?></textarea></div>
    <button type="submit" class="btn btn-add">Bazaga saqlash</button>
</form></div></div></body></html>