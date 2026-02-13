<?php
session_start();

if (isset($_POST['index'])) {
    $i = $_POST['index'];
    unset($_SESSION['courses'][$i]);
    $_SESSION['courses'] = array_values($_SESSION['courses']);
}

header("Location: gpa_calculator.php");
exit;
