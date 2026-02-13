<?php
session_start();

$name = $_POST['name'];
$credit = $_POST['credit'];

$_SESSION['course_list'][] = [
    "name" => $name,
    "credit" => $credit
];

header("Location: manage_courses.php");
