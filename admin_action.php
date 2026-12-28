<?php
require_once __DIR__.'/classes/Appointment.php';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['id'])){
 $db=(new Database())->connect();
 (new Appointment($db))->delete((int)$_POST['id']);
}
header('Location: admin.php'); exit;
