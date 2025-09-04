<?php
session_start();
if (!isset($_SESSION['realname'])) {
    die("❌ غير مسموح!");
}

if (isset($_FILES['file'])) {
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    $file_name = basename($_FILES['file']['name']);
    $target = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        echo "✅ تم رفع الملف بنجاح!<br>";
        echo "<a href='$target' download>تحميل الملف</a>";
    } else {
        echo "❌ خطأ أثناء رفع الملف.";
    }
} else {
    echo "❌ لم يتم اختيار ملف.";
}
?>