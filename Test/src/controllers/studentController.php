<?php
    // โหลดไฟล์เชื่อมต่อฐานข้อมูลและ model เพียงครั้งเดียว
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../model/student.php';

    // class รับคำขอหน้า student และประสานงานระหว่าง model กับ view
    class studentController {
        // Attribute model ที่ใช้ค้นหารายชื่อนักศึกษา
        private Student $students;

        public function __construct()
        {
            // เปิด PDO connection แล้วส่งให้ model ใช้
            $database = new database();
            $db = $database->connect();

            $this->students = new student($db);
        }
        //Method index() ดึงรายชื่อทั้งหมด แล้วส่งตัวแปร $student ให้ view แสดงผล
        public function index(): void {
            // ดึงรายชื่อทั้งหมด แล้วส่งตัวแปร $student ให้ view แสดงผล
            $student = $this->students->getAll();
            // โหลด template ของหน้ารายชื่อนักศึกษา
            require __DIR__ . '/../views/student/index.php';
        }

        public function create(): void {
            // โหลด template ของหน้าเพิ่มนักศึกษา
            require __DIR__ . '/../views/student/create.php';
        }

        public function store(): void {
           $id = trim($_POST['id']?? '');
           $stdname = trim($_POST['stdname']?? '');
           $major = trim($_POST['major']?? '');
           $tel = trim($_POST['tel']?? '');

           if($id === '' || $stdname === '' || $major === '' || $tel === ''){
                exit('กรุณากรอกข้อมูลให้ครบ');
           }
            $this-> students->create($id,$stdname, $major, $tel);
            header('Location: index.php');
        }

        public function delete(): void{
            $id = (int)($_POST['id']?? 0);
            if($id <= 0){
                exit('รหัสนักศึกษาที่ส่งมาผิดพลาด');
            }
            $this->students->delete($id);
            header('Location: index.php');
            exit;
        }

        public function edit() : void {
            $id = (int) ($_GET['id'] ?? 0);
            $student = $this->students->getById($id);
            if(!$student){
                http_response_code(404);
                exit('Student not found');
            }
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
            require __DIR__ . '/../views/student/edit.php';
        }

        public function update() :void{
            //$this->checkPost();
            $this->checkPost();
            $id = (int) ($_POST['id'] ?? 0);
            $stdname = trim($_POST['stdname'] ?? '');
            $major = trim($_POST['major'] ?? '');
            $tel = trim($_POST['tel'] ?? '');

            if($id <= 0 || $stdname === '' || $major === '' || $tel === ''){
                exit('ข้อมูลไม่ถูกต้อง');
            }

            $this->students->update($id, $stdname, $major, $tel);
            header('Location: index.php');
            exit;
        }

        private function checkPost(): void{
            if($_SERVER['REQUEST_METHOD'] !== 'POST'){
                http_response_code(405);
                exit('Method Not Allowed');
            }

            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if(!hash_equals(
                $_SESSION['_csrf_token'] ?? '',
                $_POST['csrf_token'] ?? ''
            )){
                http_response_code(403);
                exit('Invalid CSRF token');
            }
        }
    }
?>