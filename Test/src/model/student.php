<?php
    // Attributes ติดต่อฐานข้อมูลเพื่ออ่านข้อมูลนักศึกษา
    class student {
        // เก็บ PDO connection ที่ controller ส่งเข้ามา
        private PDO $conn;

        // class constructor รับ connection สำหรับ query
        public function __construct(PDO $db){
            $this->conn = $db;
        }

        // READ อ่านนักศึกษาทั้งหมด แล้วคืนเป็น associative arrays
        public function getAll(): array{
            $sql = 'SELECT * FROM students';
            // prepare เตรียมคำสั่ง SQL ก่อน execute
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            // คืนผลลัพธ์ทั้งหมด โดยใช้ชื่อคอลัมน์เป็น key
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // CREATE เพิ่มนักศึกษาใหม่ลงฐานข้อมูล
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

        // DELETE ลบข้อมูลนักศึกษาที่ระบุด้วยรหัสนักศึกษา
        public function delete(int $id): bool{
            $sql = 'DELETE FROM students WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                'id' => $id
            ]);
        }
        
        // READ อ่านนักศึกษาที่ระบุด้วยรหัสนักศึกษา แล้วคืนเป็น associative array หรือ false ถ้าไม่พบ
        public function getById(int $id): array|false {
            $sql = 'SELECT * FROM students
            WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                'id' => $id
            ]);
            return $stmt->fetch();
        }

        public function update(
            int $id,
            string $stdname,
            string $major,
            string $tel
            ): bool {
            $sql = 'UPDATE students 
                    SET stdname = :stdname, 
                        major = :major, 
                        tel = :tel 
                    WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                'id' => $id,
                'stdname' => $stdname,
                'major' => $major,
                'tel' => $tel
            ]);
        }
    }
?>