<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/classes/Appointment.php';
try {
    $db=(new Database())->connect();
    $appointments=new Appointment($db);
    $action=$_GET['action'] ?? '';
    $input=json_decode(file_get_contents('php://input'),true) ?? [];
    if ($action==='list' && $_SERVER['REQUEST_METHOD']==='GET') {
        echo json_encode(['success'=>true,'data'=>$appointments->all()]); exit;
    }
    if ($action==='create' && $_SERVER['REQUEST_METHOD']==='POST') {
        $required=['fullName','phone','dept','doctor','date','time'];
        foreach($required as $key) if(empty($input[$key])) throw new Exception("Barcha majburiy maydonlarni to'ldiring.");
        if(!preg_match('/^\+?[0-9 ()-]{7,20}$/',$input['phone'])) throw new Exception("Telefon raqami noto'g'ri.");
        $appointments->create($input);
        echo json_encode(['success'=>true,'message'=>"Ariza muvaffaqiyatli saqlandi."]); exit;
    }
    if ($action==='update' && $_SERVER['REQUEST_METHOD']==='POST') {
        if(empty($input['id'])) throw new Exception("ID ko'rsatilmagan.");
        $appointments->update((int)$input['id'],$input);
        echo json_encode(['success'=>true,'message'=>"Ma'lumot yangilandi."]); exit;
    }
    if ($action==='delete' && $_SERVER['REQUEST_METHOD']==='POST') {
        if(empty($input['id'])) throw new Exception("ID ko'rsatilmagan.");
        $appointments->delete((int)$input['id']);
        echo json_encode(['success'=>true,'message'=>"Yozuv o'chirildi."]); exit;
    }
    http_response_code(400); echo json_encode(['success'=>false,'message'=>"Noto'g'ri so'rov."]);
} catch(Throwable $e) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
