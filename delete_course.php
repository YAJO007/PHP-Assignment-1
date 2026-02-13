<?php
session_start();

$index = $_GET['index'];
unset($_SESSION['course_list'][$index]);

$_SESSION['course_list'] = array_values($_SESSION['course_list']);

header("Location: manage_courses.php");
