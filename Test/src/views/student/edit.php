<?php
$student ??= [];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลนักศึกษา</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 32px 16px;
            background: #f3f6fb;
            color: #17233b;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        main {
            width: min(100%, 560px);
            margin: auto;
            padding: 32px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 50px rgba(34, 49, 84, 0.08);
        }

        h1 {
            margin: 0 0 24px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d8deea;
            border-radius: 8px;
            font: inherit;
        }

        input:focus {
            border-color: #4f46e5;
            outline: 2px solid rgba(79, 70, 229, 0.15);
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 24px;
        }

        button {
            padding: 11px 18px;
            border: 0;
            border-radius: 8px;
            background: #4f46e5;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
        }

        a {
            color: #4f46e5;
        }
    </style>
</head>
<body>
    <main>
        <h1>แก้ไขข้อมูลนักศึกษา</h1>
        <form action="index.php?action=update" method="POST">
            <input type="hidden" name="id" value="<?= (int) ($student['id'] ?? 0) ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($_SESSION['_csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <div class="field">
                <label for="id">รหัสนักศึกษา</label>
                <input type="text" id="id" value="<?= htmlspecialchars((string) ($student['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly required>
            </div>
            <div class="field">
                <label for="stdname">ชื่อนักศึกษา</label>
                <input type="text" id="stdname" name="stdname" value="<?= htmlspecialchars((string) ($student['stdname'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="field">
                <label for="major">แผนกวิชา</label>
                <input type="text" id="major" name="major" value="<?= htmlspecialchars((string) ($student['major'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="field">
                <label for="tel">เบอร์โทรศัพท์</label>
                <input type="tel" id="tel" name="tel" value="<?= htmlspecialchars((string) ($student['tel'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="actions">
                <button type="submit">บันทึกข้อมูล</button>
                <a href="index.php">กลับไปยังรายชื่อนักศึกษา</a>
            </div>
        </form>
    </main>
</body>
</html>
