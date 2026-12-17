<?php
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // โหลด controller สำหรับแสดงข้อมูลนักศึกษา
    require_once __DIR__ . '/controllers/studentController.php';

    // สร้าง controller ซึ่งจะเชื่อมต่อฐานข้อมูลและเรียก model นักศึกษา
    $controller = new studentController();
    $action = $_GET['action'] ?? 'index';
    
    switch($action){
        case 'index':
            $controller->index();
            break;
        case 'create':
            $controller->create();
            break;
        case 'store':
            // รับข้อมูลจากฟอร์ม create แล้วบันทึกลงฐานข้อมูล
            $controller->store();
            break;
        case 'delete':
            // รับรหัสนักศึกษาจากปุ่มลบแล้วลบรายการนั้น
            $controller->delete();
            break;
        case 'edit':
            $controller->edit();
            break;
        case 'update':
            $controller->update();
            break;
    }

    
?>