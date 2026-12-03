<?php
    // Attributes ติดต่อฐานข้อมูลเพื่ออ่านข้อมูลนักศึกษา
    class student {
        // เก็บ PDO connection ที่ controller ส่งเข้ามา
        private PDO $conn;

        // class constructor รับ connection สำหรับ query
        public function __construct(PDO $db){
            $this->conn = $db;
        }

        // Method อ่านแถวทั้งหมดจากตาราง students แล้วคืนเป็น associative arrays
        public function getAll(): array{
            $sql = 'SELECT * FROM students';
            // prepare เตรียมคำสั่ง SQL ก่อน execute
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            // คืนผลลัพธ์ทั้งหมด โดยใช้ชื่อคอลัมน์เป็น key
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function create(
            string $id,
            string $stdname,
            string $major,
            string $tel): bool{
                $sql = 'INSERT INTO students (id, stdname, major, tel) 
                VALUES (:id ,:stdname, :major, :tel)';
            $stmt = $this->conn->prepare($sql);
            return $stmt-> execute([
                'id' => $id,
                'stdname' => $stdname,
                'major' => $major,
                'tel' => $tel               
            ]);
        }

        public function delete(int $id): bool{
            $sql = 'DELETE FROM students WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                'id' => $id
            ]);
        }
        
    }
?>