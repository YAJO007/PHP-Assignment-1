<?php
session_start();

$grade_points = [
    "A" => 4.0,
    "B+" => 3.5,
    "B" => 3.0,
    "C+" => 2.5,
    "C" => 2.0,
    "D+" => 1.5,
    "D" => 1.0,
    "F" => 0.0
];

$total_credit = 0;
$total_weight = 0;
?>

<!DOCTYPE html>
<html>

<head>
    <title>GPA Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-6 bg-[oklch(87%_0.065_274.039)]">

    <h2 class="text-xl font-bold mb-4">ตารางเกรด</h2>

    <table class="border w-full">
        <tr class="bg-[oklch(70.7%_0.165_254.624)]">
            <th class="border p-2">วิชา</th>
            <th class="border p-2">หน่วยกิต</th>
            <th class="border p-2">เกรด</th>
            <th class="border p-2">Weighted Point</th>
            <th class="border p-2">ลบ</th>
        </tr>

        <?php foreach ($_SESSION['courses'] ?? [] as $i => $g):
            $credit = 0;
            foreach ($_SESSION['course_list'] ?? [] as $c) {
                if ($c['name'] == $g['name']) {
                    $credit = $c['credit'];
                }
            }

            $gp = $grade_points[$g['grade']] ?? 0;
            $weight = $gp * $credit;

            $total_credit += $credit;
            $total_weight += $weight;
        ?>

            <tr>
                <td class="border p-2"><?= $g['name'] ?></td>
                <td class="border p-2"><?= $credit ?></td>
                <td class="border p-2"><?= $g['grade'] ?></td>
                <td class="border p-2"><?= $weight ?></td>
                <td class="border p-2 text-center">
                    <a href="delete_grade.php?index=<?= $i ?>"
                        onclick="return confirm('ลบวิชานี้จริงไหม?')"
                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        ลบ
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>
    </table>

    <?php
    $gpa = ($total_credit > 0) ? $total_weight / $total_credit : 0;
    ?>

    <h3 class="text-xl font-bold mt-4">หน่วยกิตรวม: <?= $total_credit ?></h3>
    <h3 class="text-xl font-bold mt-4">คะแนนรวม: <?= $total_weight ?></h3>
    <h3 class="text-xl font-bold mt-4">GPA: <?= number_format($gpa, 2) ?></h3>

    <div class="mt-4 space-x-2">
        <a href="add_grade.php" class="bg-green-500 text-white px-4 py-2 rounded">เพิ่มเกรด</a>
        <a href="manage_courses.php" class="bg-blue-500 text-white px-4 py-2 rounded">จัดการรายวิชา</a>
        <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded">หน้าหลัก</a>
    </div>

</body>

</html>