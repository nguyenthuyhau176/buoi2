<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả nhập sách</title>
</head>
<body>
    <h2>Kết quả dữ liệu đã nhập</h2>

    <?php
    // Kiểm tra dữ liệu GET
    if (!empty($_GET)) {
        echo "<h3>Dữ liệu nhận qua GET:</h3>";
        echo "Tên sách: " . $_GET['ten_sach'] . "<br>";
        echo "Tác giả: " . $_GET['tac_gia'] . "<br>";
        echo "Nhà xuất bản: " . $_GET['nxb'] . "<br>";
        echo "Năm xuất bản: " . $_GET['nam_xb'] . "<br>";
    }

    // Kiểm tra dữ liệu POST
    if (!empty($_POST)) {
        echo "<h3>Dữ liệu nhận qua POST:</h3>";
        echo "Tên sách: " . $_POST['ten_sach'] . "<br>";
        echo "Tác giả: " . $_POST['tac_gia'] . "<br>";
        echo "Nhà xuất bản: " . $_POST['nxb'] . "<br>";
        echo "Năm xuất bản: " . $_POST['nam_xb'] . "<br>";
    }
    ?>
</body>
</html>
