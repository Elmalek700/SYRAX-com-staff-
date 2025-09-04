<?php
session_start();

$fixed_password = "GentlemanandAhmedisyourowners";

if ($_POST['password'] === $fixed_password && !empty($_POST['realname'])) {
    $_SESSION['realname'] = $_POST['realname'];
    header("Location: upload.php");
    exit();
} else {
    echo "❌ كلمة المرور أو الاسم غير صحيح!";
}
?>