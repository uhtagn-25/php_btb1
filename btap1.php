<?php
$user = "bạn"; // hoặc $_SESSION['user'] nếu có session
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang chủ</title>
</head>
<body>
  <h1>Website Demo</h1>
  <p>Nội dung trang web của bạn...</p>

  <script>
    alert("Chào mừng <?= htmlspecialchars($user) ?> đến với website của chúng tôi!");
  </script>
</body>
</html>