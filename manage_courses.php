<?php
session_start();

// ถ้ายังไม่มี session ให้สร้าง
if (!isset($_SESSION['course_list'])) $_SESSION['course_list'] = [];
if (!isset($_SESSION['courses'])) $_SESSION['courses'] = [];
?>
<!DOCTYPE html>
<html>

<head>
    <title>จัดการรายวิชา</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-6 bg-[oklch(87%_0.065_274.039)]">

    <h1 class="text-xl font-bold mb-2 text-center">จัดการรายวิชา</h1>
    <h2 class="text-xl font-bold mb-2">เพิ่มรายวิชาใหม่</h2>

    <form action="add_course.php" method="post" class="flex gap-2 mb-4">
        <input type="text" name="name" placeholder="ชื่อวิชา" required class="border p-2">
        <input type="number" name="credit" placeholder="หน่วยกิต" required class="border p-2">
        <button class="bg-blue-500 text-white px-3 py-2 rounded">เพิ่มรายวิชา</button>
    </form>

    <h2 class="text-xl font-bold mb-2">รายชื่อรายวิชาปันจุบัน</h2>

    <table class="border w-full bg-white shadow">
        <tr class="bg-[oklch(70.7%_0.165_254.624)]">
            <th class="border p-2 text-center">ชื่อรายวิชา</th>
            <th class="border p-2 text-center">หน่วยกิต</th>
            <th class="border p-2 text-center">การดำเนินการ</th>
        </tr>

        <?php
        foreach ($_SESSION['course_list'] as $i => $c) {
            
            $used = false;
            foreach ($_SESSION['courses'] as $g) {
                if ($g['name'] == $c['name']) {
                    $used = true;
                    break;
                }
            }
        ?>
            <tr>
                <td class="border border-gray-500 p-2 text-center"><?php echo $c['name']; ?></td>
                <td class="border border-gray-500 p-2 text-center"><?php echo $c['credit']; ?></td>

                <td class="border border-gray-500 p-2 text-right">
                    <?php if (!$used): ?>
                        <a href="delete_course.php?index=<?php echo $i; ?>"
                           class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                           ลบ
                        </a>
                    <?php else: ?>
                        <span class="text-gray-400">ถูกใช้แล้ว</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="index.php" class="text-blue-500 hover:text-blue-700">กลับหน้าหลัก</a>

</body>

</html>
