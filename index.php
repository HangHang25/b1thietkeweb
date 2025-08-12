<?php
// index.php - navigation to 4 exercises
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Bộ bài tập PHP Buổi 1)</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
  <div class="container">
    <h1>Bộ bài tập PHP Buổi 1</h1>
    <nav class="nav">
      <a href="bt1/index.php">BT1: Hello, World!</a>
      <a href="bt2/index.php">BT2: Bảng 100 sách</a>
      <a href="bt3/index.php">BT3: Hàm phép tính & kiểm tra</a>
      <a href="bt4/index.php">BT4: Các hàm xử lý mảng</a>
    </nav>
  </div>
</header>

<main class="container">
  <div class="card">
    <h2>Hướng dẫn</h2>
    <p>Đây là trang tổng, chứa liên kết đến 4 bài theo yêu cầu.</p>
    <ul>
      <li><span class="badge">BT1</span> In chuỗi <strong>Hello, World!</strong>, từ “Hello” in đậm.</li>
      <li><span class="badge">BT2</span> Tạo bảng 100 dòng. Nâng cao: phân trang 10 dòng/trang.</li>
      <li><span class="badge">BT3</span> Viết file hàm, file giao diện dùng <code>require</code> để gọi hàm (tổng, hiệu, tích, thương, nguyên tố, chẵn/lẻ).</li>
      <li><span class="badge">BT4</span> Viết file hàm xử lý mảng (max, min, tổng, kiểm tra phần tử, sắp xếp) và trang sử dụng. Có CSS riêng.</li>
    </ul>
  </div>
</main>

<footer class="footer">
  <div class="container">© Lập trình web</div>
</footer>
</body>
</html>
