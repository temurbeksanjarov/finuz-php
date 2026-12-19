<?php
require_once "Database.php";
require_once "News.php";
$db = (new Database())->getConnection();
$newsObj = new News($db);
$id = (int)($_GET["id"] ?? 0);
if ($id > 0) { $newsObj->delete($id); }
header("Location: index.php");
exit;