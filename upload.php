<?php
session_start();
if (!isset($_SESSION['realname'])) {
    die("❌ يجب تسجيل الدخول أولاً!");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>رفع الملفات - SYRAX Storage</title>
  <style>
    body{font-family:sans-serif;background:#1f1c2c;color:#fff;text-align:center;padding:40px;}
    .box{background:#2a2734;padding:25px;border-radius:12px;max-width:400px;margin:auto;}
    input,button{margin:10px 0;padding:10px;width:100%;border:none;border-radius:8px;}
    button{background:#ff416c;color:#fff;cursor:pointer;}
    button:hover{background:#ff4b2b;}
  </style>
</head>
<body>
  <div class="box">
    <h2>اهلاً, <?php echo $_SESSION['realname']; ?> 👋</h2>
    <form action="save.php" method="POST" enctype="multipart/form-data">
      <input type="file" name="file" required>
      <button type="submit">رفع الملف</button>
    </form>
  </div>
</body>
</html>