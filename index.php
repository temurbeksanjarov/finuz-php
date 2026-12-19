<?php
require_once "Database.php";
require_once "News.php";

$db = (new Database())->getConnection();
$newsObj = new News($db);

$bolim = $_GET["bolim"] ?? "bosh";
$tanlangan = $_GET["toifa"] ?? "Barchasi";
$yangiliklar = $newsObj->getAll($tanlangan);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Iqtisodiyot va Biznes Axborot Portali</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background: #f1f5f9; color: #0f172a; font-size: 19px; line-height: 1.5; }
        header { background: linear-gradient(135deg, #1e3a8a, #2563eb); color: #fff; padding: 22px 5%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        header h1 { font-size: 24px; }
        nav { display: flex; gap: 10px; flex-wrap: wrap; }
        nav a { color: #fff; text-decoration: none; font-weight: bold; padding: 10px 16px; border-radius: 8px; background: rgba(255,255,255,0.15); transition: 0.2s; }
        nav a:hover, nav a.active { background: #fff; color: #1e3a8a; }
        .container { max-width: 1150px; margin: 30px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 18px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 12px; border-left: 6px solid #2563eb; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .stat-card h2 { font-size: 26px; color: #1e3a8a; margin-top: 6px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; }
        .filters a { display: inline-block; padding: 10px 18px; background: #fff; color: #1e3a8a; text-decoration: none; border-radius: 8px; font-weight: bold; margin-right: 8px; border: 2px solid #cbd5e1; }
        .filters a.active, .filters a:hover { background: #1e3a8a; color: #fff; border-color: #1e3a8a; }
        .btn { display: inline-block; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; font-size: 18px; }
        .btn-add { background: #16a34a; color: #fff; }
        .btn-edit { background: #f59e0b; color: #fff; padding: 8px 14px; font-size: 16px; }
        .btn-del { background: #dc2626; color: #fff; padding: 8px 14px; font-size: 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 20px; }
        .card { background: #fff; padding: 24px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); display: flex; flex-direction: column; justify-content: space-between; }
        .badge { display: inline-block; background: #dbeafe; color: #1e40af; padding: 5px 12px; border-radius: 6px; font-size: 15px; font-weight: bold; margin-bottom: 10px; }
        .card h3 { font-size: 22px; margin-bottom: 10px; }
        .card p { color: #334155; margin-bottom: 15px; }
        .card-footer { display: flex; justify-content: space-between; border-top: 1px solid #e2e8f0; padding-top: 14px; }
        .calc-box { background: #fff; padding: 25px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .calc-box input, .calc-box select { width: 100%; padding: 12px; font-size: 18px; border: 2px solid #cbd5e1; border-radius: 8px; margin: 8px 0 16px; }
        .result { background: #dcfce7; color: #166534; padding: 14px; border-radius: 8px; font-weight: bold; font-size: 21px; }
        footer { text-align: center; padding: 25px; margin-top: 50px; background: #0f172a; color: #cbd5e1; }
    </style>
</head>
<body>
<header>
    <h1>Iqtisodiyot va Biznes Portali</h1>
    <nav>
        <a href="?bolim=bosh" class="<?= $bolim === 'bosh' ? 'active' : '' ?>">🏠 Bosh sahifa</a>
        <a href="?bolim=yangiliklar" class="<?= $bolim === 'yangiliklar' ? 'active' : '' ?>">📰 Yangiliklar (MySQL)</a>
        <a href="?bolim=loyihalar" class="<?= $bolim === 'loyihalar' ? 'active' : '' ?>">💼 Biznes loyihalar</a>
        <a href="?bolim=kalkulyator" class="<?= $bolim === 'kalkulyator' ? 'active' : '' ?>">🧮 Kalkulyator</a>
    </nav>
</header>

<div class="container">

    <?php if ($bolim === 'bosh' || $bolim === 'yangiliklar'): ?>
        <?php if ($bolim === 'bosh'): ?>
            <div class="stats">
                <div class="stat-card"><span>💵 1 AQSH dollari (USD)</span><h2>12 850 so‘m</h2></div>
                <div class="stat-card"><span>📈 YAIM yillik o‘sishi</span><h2>+6.2%</h2></div>
                <div class="stat-card"><span>🏦 Asosiy stavka</span><h2>13.5%</h2></div>
                <div class="stat-card"><span>🌍 Eksport hajmi</span><h2>$26.4 mlrd</h2></div>
            </div>
        <?php endif; ?>

        <div class="top-bar">
            <div class="filters">
                <?php foreach (["Barchasi", "Iqtisodiyot", "Biznes", "Moliya"] as $t): ?>
                    <a href="?bolim=<?= $bolim ?>&toifa=<?= $t ?>" class="<?= $tanlangan === $t ? "active" : "" ?>"><?= $t ?></a>
                <?php endforeach; ?>
            </div>
            <a href="create.php" class="btn btn-add">+ Yangi yangilik qo‘shish</a>
        </div>

        <div class="grid">
            <?php foreach ($yangiliklar as $item): ?>
                <div class="card">
                    <div>
                        <span class="badge"><?= htmlspecialchars($item["toifa"]) ?> | <?= htmlspecialchars($item["sana"]) ?></span>
                        <h3><?= htmlspecialchars($item["sarlavha"]) ?></h3>
                        <p><?= htmlspecialchars($item["matn"]) ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="edit.php?id=<?= $item["id"] ?>" class="btn btn-edit">✏️ Tahrirlash</a>
                        <a href="delete.php?id=<?= $item["id"] ?>" class="btn btn-del" onclick="return confirm('Rostdan ham o‘chirmoqchimisiz?')">🗑️ O‘chirish</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php elseif ($bolim === 'loyihalar'): ?>
        <h2 style="margin-bottom:20px;">💼 Tayyor biznes loyihalar katalogi</h2>
        <div class="grid">
            <div class="card">
                <div>
                    <span class="badge">Qishloq xo‘jaligi • Sarmoya: 35 mln so‘m</span>
                    <h3>Issiqxona xo‘jaligi tashkil etish</h3>
                    <p>Yil davomida sabzavot va ko‘katlar yetishtirish. O‘rtacha oylik sof foyda: 6–8 mln so‘m.</p>
                </div>
            </div>
            <div class="card">
                <div>
                    <span class="badge">Xizmat ko‘rsatish • Sarmoya: 50 mln so‘m</span>
                    <h3>Avtomobillarga tezkor xizmat ko‘rsatish</h3>
                    <p>Moy almashtirish va diagnostika shoxobchasi. O‘rtacha oylik sof foyda: 10–12 mln so‘m.</p>
                </div>
            </div>
            <div class="card">
                <div>
                    <span class="badge">Ishlab chiqarish • Sarmoya: 80 mln so‘m</span>
                    <h3>Qandolat va non mahsulotlari sexi</h3>
                    <p>Mahalliy bozor va do‘konlar uchun kunlik yangi mahsulot yetkazib berish. Oylik foyda: 15 mln so‘m.</p>
                </div>
            </div>
        </div>

    <?php elseif ($bolim === 'kalkulyator'): ?>
        <h2 style="margin-bottom:20px;">🧮 Moliyaviy va biznes kalkulyatorlar</h2>
        <div class="grid">
            <div class="calc-box">
                <h3>💱 Valyuta konvertori</h3>
                <label>Miqdor:</label>
                <input type="number" id="valMiqdor" value="100" oninput="hisoblaValyuta()">
                <label>Valyuta:</label>
                <select id="valKurs" onchange="hisoblaValyuta()">
                    <option value="12850">USD — 12 850 so‘m</option>
                    <option value="13920">EUR — 13 920 so‘m</option>
                    <option value="136">RUB — 136 so‘m</option>
                </select>
                <div class="result" id="valNatija">1 285 000 so‘m</div>
            </div>

            <div class="calc-box">
                <h3>📊 Biznes foyda kalkulyatori</h3>
                <label>Oylik xarajat (so‘m):</label>
                <input type="number" id="xarajat" value="15000000" oninput="hisoblaFoyda()">
                <label>Oylik daromad (so‘m):</label>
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
    <?php endif; ?>

</div>

<footer>
    <strong>Sanjarov Temurbek (KI-25-01)</strong> — Web dasturlashga kirish | PHP OOP & MySQL CRUD (2026)
</footer>
</body>
</html>
