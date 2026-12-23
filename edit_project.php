<?php
require_once "Auth.php";
require_once "Database.php";
require_once "News.php";

Auth::requireAdmin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION["flash_error"] = "Xavfsizlik xatosi: O‘chirish faqat POST so‘rovi orqali amalga oshiriladi (GET taqiqlangan)!";
    header("Location: index.php");
    exit;
}

if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
    $_SESSION["flash_error"] = "Xavfsizlik xatosi: CSRF token yaroqsiz!";
    header("Location: index.php");
    exit;
}

$id = (int)($_POST["id"] ?? 0);
$db = (new Database())->getConnection();
$newsObj = new News($db);

if ($newsObj->delete($id)) {
    $_SESSION["flash_success"] = "ID={$id} yangilik bazadan muvaffaqiyatli o‘chirildi!";
} else {
    $_SESSION["flash_error"] = "Xatolik: ID={$id} bo‘lgan yozuv topilmadi yoki allaqachon o‘chirilgan!";
}

header("Location: index.php");
exit;