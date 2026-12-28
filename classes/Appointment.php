<?php
require_once __DIR__ . '/../config/Database.php';

class Appointment {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function all(): array {
        return $this->db->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetchAll();
    }
    public function find(int $id): array|false {
        $s=$this->db->prepare("SELECT * FROM appointments WHERE id=?");
        $s->execute([$id]); return $s->fetch();
    }
    public function create(array $d): bool {
        $s=$this->db->prepare("INSERT INTO appointments(full_name,phone,department,doctor,appointment_date,appointment_time,note) VALUES(?,?,?,?,?,?,?)");
        return $s->execute([$d['fullName'],$d['phone'],$d['dept'],$d['doctor'],$d['date'],$d['time'],$d['note']]);
    }
    public function update(int $id,array $d): bool {
        $s=$this->db->prepare("UPDATE appointments SET full_name=?,phone=?,department=?,doctor=?,appointment_date=?,appointment_time=?,note=? WHERE id=?");
        return $s->execute([$d['fullName'],$d['phone'],$d['dept'],$d['doctor'],$d['date'],$d['time'],$d['note'],$id]);
    }
    public function delete(int $id): bool {
        $s=$this->db->prepare("DELETE FROM appointments WHERE id=?");
        return $s->execute([$id]);
    }
}
