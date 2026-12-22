# Iqtisodiyot va Biznes Axborot Portali (finuz-php)

**Talaba:** Sanjarov Temurbek (KI-25-01)
**Fan:** Web dasturlashga kirish

## Bajarilgan texnik talablar
1. **PHP OOP va PDO:** Database, News, Auth va PortalData klasslari orqali MySQL bazasi bilan xavfsiz ishlash.
2. **Server validatsiyasi (create.php, edit.php):** Bo'sh sarlavha, noto'g'ri sana (YYYY-MM-DD), mavjud bo'lmagan toifa va 2000 belgidan uzun matnlarni rad etish.
3. **Admin nazorati, POST va CSRF:** Yangilik qo'shish, tahrirlash, o'chirish (delete.php faqat POST + CSRF) va kurslarni yangilash faqat Administrator uchun ruxsat etilgan.
4. **Natija tekshiruvi (rowCount):** Mavjud bo'lmagan ID tahrirlanganda yoki o'chirilganda aniq xabar chiqariladi.
5. **Dinamik ma'lumotlar va AJAX:** Biznes loyihalar va valyuta kurslari (manbasi bilan) MySQL bazasida saqlanadi; AJAX qidiruv, filtr va sahifalash ishlaydi.

## O'rnatish (XAMPP)
1. XAMPP Control Panel orqali Apache va MySQL ni ishga tushiring (Start).
2. Loyiha papkasini C:\xampp\htdocs\finuz-php manziliga joylashtiring.
3. http://localhost/phpmyadmin sahifasiga kirib, Import bo'limi orqali finuz_db.sql faylini yuklang (CREATE DATABASE va USE avtomatik bajariladi).
4. Brauzerda http://localhost/finuz-php/index.php manzilini oching.

## Administrator kirish ma'lumotlari
- **Login:** admin
- **Parol:** admin123
