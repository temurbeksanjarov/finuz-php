<?php
require_once "Database.php";
require_once "News.php";
$db = (new Database())->getConnection();
$newsObj = new News($db);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newsObj->create($_POST["sarlavha"], $_POST["toifa"], $_POST["matn"], $_POST["sana"]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head><meta charset="UTF-8"><title>Yangilik qo‘shish</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>FinUz — Yangilik qo‘shish</h1><nav><a href="index.php">Orqaga</a></nav></header>
<div class="container">
<form method="POST" class="form-box">
<div class="form-group"><label>Sarlavha:</label><input type="text" name="sarlavha" required></div>
<div class="form-group"><label>Toifa:</label><select name="toifa"><option value="Iqtisodiyot">Iqtisodiyot</option><option value="Biznes">Biznes</option><option value="Moliya">Moliya</option></select></div>
<div class="form-group"><label>Sana:</label><input type="date" name="sana" value="<?= date("Y-m-d") ?>" required></div>
<div class="form-group"><label>Matn:</label><textarea name="matn" rows="4" required></textarea></div>
<button type="submit" class="btn btn-add">Saqlash</button>
</form></div></body></html>