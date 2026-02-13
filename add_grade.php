<?php
session_start();
if (!isset($_SESSION['courses'])) $_SESSION['courses'] = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['courses'][] = [
        "name" => $_POST['name'],
        "grade" => $_POST['grade']
    ];
    header("Location: gpa_calculator.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Grade</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h2 class="text-xl font-bold mb-4">เพิ่มเกรด</h2>

<form method="post">
<select name="name" class="border p-2">
<?php foreach($_SESSION['course_list'] as $c): ?>
<option value="<?=$c['name']?>"><?=$c['name']?></option>
<?php endforeach; ?>
</select>

<input type="text" name="grade" placeholder="A, B+, B, C+, C, D+, D, F" required class="border p-2">
<button class="bg-green-500 text-white px-4 py-2 rounded">บันทึก</button>
</form>

<a href="gpa_calculator.php" class="text-blue-500 mt-4 inline-block">← กลับ</a>

</body>
</html>
