# Salomatlik poliklinikasi — PHP/MySQL versiyasi

## Talablar bilan mosligi
- HTML/CSS: avvalgi ko'p sahifali sayt va moslashuvchan dizayn saqlangan.
- JavaScript: qidiruv, filtrlash, modal va forma; qabul ma'lumotlari `fetch()` orqali AJAX bilan yuboriladi.
- PHP: `api.php` ma'lumotni qabul qiladi, tekshiradi va qayta ishlaydi.
- PHP OOP: `Database` va `Appointment` sinflari, konstruktor va metodlar.
- MySQL: `database.sql` faylida `appointments` jadvali.
- CRUD: API orqali Create, Read, Update, Delete. Qabul sahifasida Create/Read/Delete, Update esa `api.php?action=update` endpointi orqali.
- GitHub: barcha kodlar, SQL va ushbu yo'riqnoma.

## XAMPP da ishga tushirish
1. XAMPP Control Panel'da Apache va MySQL ni ishga tushiring.
2. `salomatlik` papkasini `C:\xampp\htdocs\` ichiga joylashtiring.
3. Brauzerda `http://localhost/phpmyadmin` manzilini oching.
4. Import bo'limidan loyiha ichidagi `database.sql` faylini import qiling. Bu `salomatlik_db` bazasi va `appointments` jadvalini yaratadi.
5. `config/Database.php` ichidagi host, dbname, username va password qiymatlarini MySQL sozlamangizga moslang. Standart XAMPP odatda root va bo'sh paroldan foydalanadi.
6. `http://localhost/salomatlik/info.php` — PHP tekshiruvi.
7. `http://localhost/salomatlik/test_db.php` — MySQL ulanish tekshiruvi.
8. `http://localhost/salomatlik/` — asosiy sayt.
9. `http://localhost/salomatlik/qabul.php` — ariza yuborish va bazadagi yozuvlarni ko'rish.
10. `http://localhost/salomatlik/admin.php` — yozuvlarni ko'rish va o'chirish.

## CRUD endpointlari
- `GET api.php?action=list` — yozuvlarni o'qish (Read).
- `POST api.php?action=create` — yangi yozuv qo'shish (Create).
- `POST api.php?action=update` — yozuvni yangilash (Update). JSON tarkibida `id` va forma maydonlari bo'lishi kerak.
- `POST api.php?action=delete` — yozuvni o'chirish (Delete). JSON: `{"id":1}`.

## Muhim
- GitHub Pages PHP/MySQL kodini ishga tushirmaydi. Saytning PHP qismini XAMPP yoki PHP/MySQL qo'llaydigan hostingda namoyish qiling. GitHub'ga manba kodlari va SQL faylini yuklang.
- `admin.php` o'quv topshirig'i uchun sodda boshqaruv sahifasi. Haqiqiy internet serveriga joylashdan oldin login/parol bilan himoyalash, CSRF himoyasi va rollarni qo'shish kerak.
