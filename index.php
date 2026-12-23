<?php
require_once "Auth.php";
require_once "Database.php";
require_once "News.php";
require_once "PortalData.php";

$db = (new Database())->getConnection();
$newsObj = new News($db);
$portalObj = new PortalData($db);

if ($_SERVER["REQUEST_METHOD"] === "POST" && Auth::isAdmin() && Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
    if (isset($_POST["update_settings"])) {
        $settingErrors = [];
        foreach ($_POST["qiymat"] as $k => $v) {
            $manba = $_POST["manba"][$k] ?? "";
            $err = PortalData::validateSetting($k, (string)$v, (string)$manba);
            if ($err !== null) {
                $settingErrors[] = $err;
            }
        }
        if (empty($settingErrors)) {
            foreach ($_POST["qiymat"] as $k => $v) {
                $manba = $_POST["manba"][$k] ?? "O‘zR Markaziy banki";
                $portalObj->updateSetting($k, (string)$v, (string)$manba);
            }
            $_SESSION["flash_success"] = "Valyuta kurslari va ko‘rsatkichlar yangilandi!";
        } else {
            $_SESSION["flash_error"] = implode(" ", $settingErrors);
        }
        header("Location: index.php?bolim=sozlamalar");
        exit;
    }
    if (isset($_POST["add_project"])) {
        $nomi = $_POST["nomi"] ?? "";
        $soha = $_POST["soha"] ?? "";
        $sarmoya = $_POST["sarmoya"] ?? "";
        $foyda = $_POST["foyda"] ?? "";
        $tavsif = $_POST["tavsif"] ?? "";

        $projErrors = PortalData::validateProject($nomi, $soha, $sarmoya, $foyda, $tavsif);
        if (empty($projErrors)) {
            $portalObj->addProject($nomi, $soha, $sarmoya, $foyda, $tavsif);
            $_SESSION["flash_success"] = "Yangi biznes loyiha bazaga qo‘shildi!";
        } else {
            $_SESSION["flash_error"] = implode(" ", $projErrors);
        }
        header("Location: index.php?bolim=loyihalar");
        exit;
    }
}

$bolim = $_GET["bolim"] ?? "bosh";
$tanlangan = $_GET["toifa"] ?? "Barchasi";
$qidiruv = $_GET["q"] ?? "";
$page = max(1, (int)($_GET["page"] ?? 1));

$newsData = $newsObj->getPaginated($tanlangan, $qidiruv, $page, 4);
$settings = $portalObj->getSettings();
$loyihalar = $portalObj->getProjects();

$flashSuccess = $_SESSION["flash_success"] ?? "";
$flashError = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Iqtisodiyot va Biznes Axborot Portali</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Iqtisodiyot va Biznes Portali</h1>
    <nav>
        <a href="?bolim=bosh" class="<?= $bolim === 'bosh' ? 'active' : '' ?>">Bosh sahifa</a>
        <a href="?bolim=yangiliklar" class="<?= $bolim === 'yangiliklar' ? 'active' : '' ?>">Yangiliklar</a>
        <a href="?bolim=loyihalar" class="<?= $bolim === 'loyihalar' ? 'active' : '' ?>">Biznes loyihalar</a>
        <a href="?bolim=kalkulyator" class="<?= $bolim === 'kalkulyator' ? 'active' : '' ?>">Kalkulyator</a>
        <?php if (Auth::isAdmin()): ?>
            <a href="?bolim=sozlamalar" class="<?= $bolim === 'sozlamalar' ? 'active' : '' ?>">Kurslarni yangilash</a>
            <a href="login.php?logout=1" class="logout-btn">Chiqish (Admin)</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Admin kirish</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <?php if ($flashSuccess): ?><div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>

    <?php if ($bolim === 'bosh' || $bolim === 'yangiliklar'): ?>
        <?php if ($bolim === 'bosh'): ?>
            <div class="stats">
                <?php foreach (["usd", "yaim", "stavka", "eksport"] as $k): if (!isset($settings[$k])) continue; $s = $settings[$k]; ?>
                    <div class="stat-card">
                        <span><?= htmlspecialchars($s["nomi"]) ?></span>
                        <h2><?= htmlspecialchars($s["qiymat"]) ?></h2>
                        <small>Manba: <?= htmlspecialchars($s["manba"]) ?> (<?= htmlspecialchars($s["yangilangan"]) ?>)</small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="top-bar">
            <div class="filters" id="filterBtns">
                <?php foreach (["Barchasi", "Iqtisodiyot", "Biznes", "Moliya"] as $t): ?>
                    <button type="button" data-toifa="<?= $t ?>" class="<?= $tanlangan === $t ? "active" : "" ?>" onclick="selectCategory('<?= $t ?>')"><?= $t ?></button>
                <?php endforeach; ?>
            </div>
            <?php if (Auth::isAdmin()): ?>
                <a href="create.php" class="btn btn-add">+ Yangi yangilik qo‘shish</a>
            <?php endif; ?>
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" value="<?= htmlspecialchars($qidiruv) ?>" placeholder="Yangilik bo‘yicha AJAX qidiruv..." oninput="loadNews(1)">
            <button type="button" class="btn btn-add" onclick="loadNews(1)">Qidirish</button>
        </div>

        <div class="grid" id="newsGrid">
            <?php foreach ($newsData["items"] as $item): ?>
                <div class="card">
                    <div>
                        <span class="badge"><?= htmlspecialchars($item["toifa"]) ?> | <?= htmlspecialchars($item["sana"]) ?></span>
                        <h3><?= htmlspecialchars($item["sarlavha"]) ?></h3>
                        <p><?= htmlspecialchars($item["matn"]) ?></p>
                    </div>
                    <?php if (Auth::isAdmin()): ?>
                        <div class="card-footer">
                            <a href="edit.php?id=<?= $item["id"] ?>" class="btn btn-edit">Tahrirlash</a>
                            <form method="POST" action="delete.php" onsubmit="return confirm('O‘chirilsinmi?')" style="margin:0;">
                                <input type="hidden" name="id" value="<?= $item["id"] ?>">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <button type="submit" class="btn btn-del">O‘chirish</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="pagination" id="paginationBox">
            <?php for ($p = 1; $p <= $newsData["totalPages"]; $p++): ?>
                <a href="?bolim=<?= $bolim ?>&toifa=<?= urlencode($tanlangan) ?>&q=<?= urlencode($qidiruv) ?>&page=<?= $p ?>" class="<?= $p === $newsData["page"] ? 'active' : '' ?>" onclick="event.preventDefault(); loadNews(<?= $p ?>);"><?= $p ?></a>
            <?php endfor; ?>
        </div>
        <script>
            let currentToifa = <?= json_encode($tanlangan) ?>;
            function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
            function selectCategory(toifa) {
                currentToifa = toifa;
                document.querySelectorAll('#filterBtns button').forEach(b => b.classList.toggle('active', b.dataset.toifa === toifa));
                loadNews(1);
            }
            function loadNews(page) {
                const q = document.getElementById('searchInput').value;
                fetch('ajax_news.php?toifa=' + encodeURIComponent(currentToifa) + '&q=' + encodeURIComponent(q) + '&page=' + page)
                    .then(r => r.json())
                    .then(data => {
                        const grid = document.getElementById('newsGrid');
                        if (!data.items.length) {
                            grid.innerHTML = '<div class="card"><h3>Yangilik topilmadi.</h3></div>';
                        } else {
                            grid.innerHTML = data.items.map(i => `
                                <div class="card">
                                    <div>
                                        <span class="badge">${esc(i.toifa)} | ${esc(i.sana)}</span>
                                        <h3>${esc(i.sarlavha)}</h3>
                                        <p>${esc(i.matn)}</p>
                                    </div>
                                    ${data.isAdmin ? `<div class="card-footer">
                                        <a href="edit.php?id=${i.id}" class="btn btn-edit">Tahrirlash</a>
                                        <form method="POST" action="delete.php" onsubmit="return confirm('O‘chirilsinmi?')" style="margin:0;">
                                            <input type="hidden" name="id" value="${i.id}">
                                            <input type="hidden" name="csrf_token" value="${esc(data.csrf)}">
                                            <button type="submit" class="btn btn-del">O‘chirish</button>
                                        </form>
                                    </div>` : ''}
                                </div>`).join('');
                        }
                        let html = '';
                        for (let p = 1; p <= data.totalPages; p++) {
                            html += `<a href="#" class="${p === data.page ? 'active' : ''}" onclick="event.preventDefault(); loadNews(${p});">${p}</a>`;
                        }
                        document.getElementById('paginationBox').innerHTML = html;
                    });
            }
        </script>

    <?php elseif ($bolim === 'loyihalar'): ?>
        <h2 style="margin-bottom:20px;">Biznes loyihalar katalogi (MySQL bazasidan)</h2>
        <?php if (Auth::isAdmin()): ?>
            <div class="form-box" style="margin-bottom:25px;">
                <h3 style="margin-bottom:12px;">+ Yangi biznes loyiha qo‘shish</h3>
                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                    <input type="hidden" name="add_project" value="1">
                    <div class="form-group"><label>Loyiha nomi:</label><input type="text" name="nomi"></div>
                    <div class="form-group"><label>Soha:</label><input type="text" name="soha"></div>
                    <div class="form-group"><label>Sarmoya:</label><input type="text" name="sarmoya"></div>
                    <div class="form-group"><label>Oylik foyda:</label><input type="text" name="foyda"></div>
                    <div class="form-group"><label>Tavsif:</label><textarea name="tavsif" rows="3"></textarea></div>
                    <button type="submit" class="btn btn-add">Saqlash</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="grid">
            <?php foreach ($loyihalar as $l): ?>
                <div class="card">
                    <div>
                        <span class="badge"><?= htmlspecialchars($l["soha"]) ?> | Sarmoya: <?= htmlspecialchars($l["sarmoya"]) ?></span>
                        <h3><?= htmlspecialchars($l["nomi"]) ?></h3>
                        <p><?= htmlspecialchars($l["tavsif"]) ?></p>
                        <strong>Foyda: <?= htmlspecialchars($l["foyda"]) ?></strong>
                    </div>
                    <?php if (Auth::isAdmin()): ?>
                        <div class="card-footer">
                            <a href="edit_project.php?id=<?= $l["id"] ?>" class="btn btn-edit">Tahrirlash</a>
                            <form method="POST" action="delete_project.php" onsubmit="return confirm('Loyiha o‘chirilsinmi?')" style="margin:0;">
                                <input type="hidden" name="id" value="<?= $l["id"] ?>">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <button type="submit" class="btn btn-del">O‘chirish</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    <?php elseif ($bolim === 'kalkulyator'): ?>
        <?php
            $usd = (float)($settings["usd"]["qiymat"] ?? 12850);
            $eur = (float)($settings["eur"]["qiymat"] ?? 13920);
            $rub = (float)($settings["rub"]["qiymat"] ?? 136);
            $manba = $settings["usd"]["manba"] ?? "O‘zR Markaziy banki";
            $sanaKurs = $settings["usd"]["yangilangan"] ?? date("Y-m-d");
        ?>
        <h2 style="margin-bottom:20px;">Moliyaviy kalkulyatorlar</h2>
        <div class="grid">
            <div class="calc-box">
                <h3>Valyuta konvertori</h3>
                <p style="font-size:14px; color:#64748b; margin-top:4px;">Manba: <?= htmlspecialchars($manba) ?> (<?= htmlspecialchars($sanaKurs) ?>)</p>
                <label>Miqdor:</label>
                <input type="number" id="valMiqdor" value="100" oninput="hisoblaValyuta()">
                <label>Valyuta:</label>
                <select id="valKurs" onchange="hisoblaValyuta()">
                    <option value="<?= $usd ?>">USD — <?= number_format($usd, 0, '', ' ') ?> so‘m</option>
                    <option value="<?= $eur ?>">EUR — <?= number_format($eur, 0, '', ' ') ?> so‘m</option>
                    <option value="<?= $rub ?>">RUB — <?= number_format($rub, 0, '', ' ') ?> so‘m</option>
                </select>
                <div class="result" id="valNatija"><?= number_format(100 * $usd, 0, '', ' ') ?> so‘m</div>
            </div>

            <div class="calc-box">
                <h3>Biznes foyda kalkulyatori</h3>
                <label>Xarajat (so‘m):</label>
                <input type="number" id="xarajat" value="15000000" oninput="hisoblaFoyda()">
                <label>Daromad (so‘m):</label>
                <input type="number" id="daromad" value="24000000" oninput="hisoblaFoyda()">
                <div class="result" id="foydaNatija">Sof foyda: 9 000 000 so‘m</div>
            </div>
        </div>
        <script>
            function hisoblaValyuta() {
                let m = Number(document.getElementById('valMiqdor').value) || 0;
                let k = Number(document.getElementById('valKurs').value) || 0;
                document.getElementById('valNatija').innerText = (m * k).toLocaleString('ru-RU') + " so‘m";
            }
            function hisoblaFoyda() {
                let x = Number(document.getElementById('xarajat').value) || 0;
                let d = Number(document.getElementById('daromad').value) || 0;
                document.getElementById('foydaNatija').innerText = "Sof foyda: " + (d - x).toLocaleString('ru-RU') + " so‘m";
            }
        </script>

    <?php elseif ($bolim === 'sozlamalar'): ?>
        <?php Auth::requireAdmin(); ?>
        <h2 style="margin-bottom:20px;">Kurslar va ko‘rsatkichlarni yangilash</h2>
        <form method="POST" class="form-box" novalidate>
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <input type="hidden" name="update_settings" value="1">
            <?php foreach ($settings as $k => $s): ?>
                <div class="form-group" style="border-bottom:1px solid #e2e8f0; padding-bottom:12px;">
                    <label><?= htmlspecialchars($s["nomi"]) ?> (qiymati):</label>
                    <input type="text" name="qiymat[<?= htmlspecialchars($k) ?>]" value="<?= htmlspecialchars($s["qiymat"]) ?>">
                    <label style="font-size:14px; margin-top:6px;">Manba:</label>
                    <input type="text" name="manba[<?= htmlspecialchars($k) ?>]" value="<?= htmlspecialchars($s["manba"]) ?>">
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-add">Yangilash</button>
        </form>
    <?php endif; ?>
</div>

<footer>
    <strong>Sanjarov Temurbek (KI-25-01)</strong> — Web dasturlashga kirish | PHP OOP, PDO, MySQL, AJAX & CSRF (2026)
</footer>
</body>
</html>

