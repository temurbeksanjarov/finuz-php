<?php
require_once "Auth.php";
require_once "Database.php";
require_once "News.php";

Auth::requireAdmin();
$db = (new Database())->getConnection();
$newsObj = new News($db);

$id = (int)($_GET["id"] ?? 0);
$item = $newsObj->getById($id);
if (!$item) {
    $_SESSION["flash_error"] = "Xatolik: ID={$id} bo‘lgan yangilik bazada topilmadi!";
    header("Location: index.php");
    exit;
}

$errors = [];
$sarlavha = $item["sarlavha"];
$toifa = $item["toifa"];
$sana = $item["sana"];
$matn = $item["matn"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
        $errors[] = "CSRF token xatosi!";
    } else {
        $sarlavha = $_POST["sarlavha"] ?? "";
        $toifa = $_POST["toifa"] ?? "";
        $sana = $_POST["sana"] ?? "";
        $matn = $_POST["matn"] ?? "";

        $errors = News::validate($sarlavha, $toifa, $matn, $sana);
        if (empty($errors)) {
            $status = $newsObj->update($id, $sarlavha, $toifa, $matn, $sana);
            if ($status === "updated") {
                $_SESSION["flash_success"] = "ID={$id} yangilik muvaffaqiyatli yangilandi!";
            } elseif ($status === "unchanged") {
                $_SESSION["flash_success"] = "ID={$id} yangilik saqlandi (ma’lumotlarda o‘zgarish kiritilmadi).";
            } else {
                $_SESSION["flash_error"] = "Xatolik: ID={$id} bo‘lgan yangilik bazada topilmadi!";
            }
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head><meta charset="UTF-8"><title>Tahrirlash</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Yangilikni tahrirlash (ID: <?= $id ?>)</h1><nav><a href="index.php">← Orqaga</a></nav></header>
<div class="container"><div class="form-box">
<?php if (!empty($errors)): ?>
    <div class="alert alert-error"><ul style="margin-left:20px;">
    <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="POST" novalidate>
    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
    <div class="form-group"><label>Sarlavha:</label><input type="text" name="sarlavha" value="<?= htmlspecialchars($sarlavha) ?>"></div>
    <div class="form-group"><label>Toifa:</label><select name="toifa">
        <?php foreach (News::$allowedCategories as $t): ?>
            <option value="<?= $t ?>" <?= $toifa === $t ? "selected" : "" ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Sana:</label><input type="date" name="sana" value="<?= htmlspecialchars($sana) ?>"></div>
    <div class="form-group"><label>Matn:</label><textarea name="matn" rows="5"><?= htmlspecialchars($matn) ?></textarea></div>
    <button type="submit" class="btn btn-edit">Yangilash</button>
</form></div></div></body></html>
