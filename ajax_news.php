<?php
require_once "Auth.php";
require_once "Database.php";
require_once "News.php";

$db = (new Database())->getConnection();
$newsObj = new News($db);

$toifa = $_GET["toifa"] ?? "Barchasi";
$q = $_GET["q"] ?? "";
$page = max(1, (int)($_GET["page"] ?? 1));

$data = $newsObj->getPaginated($toifa, $q, $page, 4);
header("Content-Type: application/json; charset=utf-8");
echo json_encode([
    "items" => $data["items"],
    "total" => $data["total"],
    "page" => $data["page"],
    "totalPages" => $data["totalPages"],
    "isAdmin" => Auth::isAdmin(),
    "csrf" => Auth::csrfToken()
], JSON_UNESCAPED_UNICODE);