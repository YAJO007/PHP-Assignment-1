<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>GPAYakultDev</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[oklch(87%_0.065_274.039)] flex items-center justify-center h-screen">

<div class="bg-[oklch(97.1%_0.013_17.38)] p-20 rounded shadow text-center space-y-10">
    <h1 class="text-2xl font-bold">ระบบคำนวณ GPA</h1>
    <div>
        <a href="manage_courses.php" class="block bg-[oklch(82.8%_0.189_84.429)] text-white px-4 py-2 rounded">จัดการรายวิชา</a>
        <p>เพิ่ม/ลบรายวิชา และหน่วยกิต</p>
    </div>
    <div>
        <a href="gpa_calculator.php" class="block bg-green-500 text-white px-4 py-2 rounded">คำนวณ GPA</a>
        <p>คำนวณ GPA และจัดการเกรด</p>
    </div>
    
</div>

</body>
</html>
