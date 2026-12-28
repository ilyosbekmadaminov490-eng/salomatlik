<?php
require_once __DIR__.'/config/Database.php';
try {
 $db=(new Database())->connect();
 echo "MySQL bazasiga muvaffaqiyatli ulandik!";
} catch(Throwable $e) {
 http_response_code(500); echo "Ulanishda xatolik: ".htmlspecialchars($e->getMessage());
}
