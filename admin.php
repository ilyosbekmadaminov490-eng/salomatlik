<?php
require_once __DIR__.'/classes/Appointment.php';
$db=(new Database())->connect();
$model=new Appointment($db);
$rows=$model->all();
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="uz"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Qabul yozuvlari</title><link rel="stylesheet" href="style.css"></head>
<body><main class="section"><div class="container content-card">
<h1>Qabul yozuvlarini boshqarish</h1><p>MySQL bazasidagi yozuvlar. O'chirish amali qaytarilmaydi.</p>
<table class="price-table"><thead><tr><th>ID</th><th>Bemor</th><th>Telefon</th><th>Bo'lim</th><th>Shifokor</th><th>Sana</th><th>Vaqt</th><th>Amal</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td><?=h($r['id'])?></td><td><?=h($r['full_name'])?></td><td><?=h($r['phone'])?></td><td><?=h($r['department'])?></td><td><?=h($r['doctor'])?></td><td><?=h($r['appointment_date'])?></td><td><?=h($r['appointment_time'])?></td>
<td><form method="post" action="admin_action.php" onsubmit="return confirm('O‘chirishni tasdiqlaysizmi?')"><input type="hidden" name="id" value="<?=h($r['id'])?>"><button class="btn btn-danger-soft btn-sm">O'chirish</button></form></td>
</tr><?php endforeach; ?>
</tbody></table><p><a class="btn btn-primary" href="qabul.php">Qabul sahifasiga qaytish</a></p>
</div></main></body></html>
