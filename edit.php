<?php
require_once "Database.php";
require_once "News.php";
$db = (new Database())->getConnection();
$newsObj = new News($db);
$id = (int)($_GET["id"] ?? 0);
$item = $newsObj->getById($id);
if (!$item) { header("Location: index.php"); exit; }
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newsObj->update($id, $_POST["sarlavha"], $_POST["toifa"], $_POST["matn"], $_POST["sana"]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head><meta charset="UTF-8"><title>Yangilikni tahrirlash</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>FinUz — Yangilikni tahrirlash</h1><nav><a href="index.php">Orqaga</a></nav></header>
<div class="container">
<form method="POST" class="form-box">
<div class="form-group"><label>Sarlavha:</label><input type="text" name="sarlavha" value="<?= htmlspecialchars($item["sarlavha"]) ?>" required></div>
<div class="form-group"><label>Toifa:</label><select name="toifa">
<?php foreach (["Iqtisodiyot", "Biznes", "Moliya"] as $t): ?>
<option value="<?= $t ?>" <?= $item["toifa"] === $t ? "selected" : "" ?>><?= $t ?></option>
<?php endforeach; ?>
</select></div>
<div class="form-group"><label>Sana:</label><input type="date" name="sana" value="<?= htmlspecialchars($item["sana"]) ?>" required></div>
<div class="form-group"><label>Matn:</label><textarea name="matn" rows="4" required><?= htmlspecialchars($item["matn"]) ?></textarea></div>
<button type="submit" class="btn btn-edit">Yangilash</button>
</form></div></body></html>