<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form Sách - GET & POST 2 Cột</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #FFDEE9, #B5FFFC);
            margin: 0;
            padding: 30px;
        }
        h2 {
            color: #ff4081;
            text-align: center;
        }
        .container {
            display: flex;
            gap: 40px;
        }
        .col {
            flex: 1;
        }
        form {
            padding: 20px;
            border-radius: 12px;
            background-color: #fff5f7;
            box-shadow: 3px 3px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h3 {
            margin-top: 0;
            color: #ff4081;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="number"] {
            width: 95%;
            padding: 8px;
            margin-top: 5px;
            border: 2px solid #ff80ab;
            border-radius: 6px;
            outline: none;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #ff4081;
            background-color: #ffe6f0;
        }
        input[type="submit"] {
            margin-top: 15px;
            background-color: #ff80ab;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #ff4081;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.1);
        }
        th {
            background-color: #ffb6c1;
            color: white;
            padding: 10px;
        }
        td {
            border: 1px solid #eee;
            padding: 10px;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #fdf2f8;
        }
    </style>
</head>
<body>
    <h2>Nhập và Hiển thị thông tin sách</h2>
    <div class="container">
        <!-- Cột trái: GET -->
        <div class="col">
            <form method="get" action="">
                <h3>Form GET</h3>
                <label>📖 Tên sách:</label>
                <input type="text" name="ten_sach">
                <label>✍️ Tác giả:</label>
                <input type="text" name="tac_gia">
                <label>🏢 Nhà xuất bản:</label>
                <input type="text" name="nxb">
                <label>📅 Năm xuất bản:</label>
                <input type="number" name="nam_xb">
                <input type="submit" value="Gửi bằng GET">
            </form>

            <?php
            if (!empty($_GET['ten_sach'])) {
                echo "<h3>Kết quả (GET)</h3>
                      <table>
                        <tr><th>Tên sách</th><th>Tác giả</th><th>Nhà xuất bản</th><th>Năm xuất bản</th></tr>
                        <tr>
                            <td>{$_GET['ten_sach']}</td>
                            <td>{$_GET['tac_gia']}</td>
                            <td>{$_GET['nxb']}</td>
                            <td>{$_GET['nam_xb']}</td>
                        </tr>
                      </table>";
            }
            ?>
        </div>

        <!-- Cột phải: POST -->
        <div class="col">
            <form method="post" action="">
                <h3>Form POST</h3>
                <label>📖 Tên sách:</label>
                <input type="text" name="ten_sach">
                <label>✍️ Tác giả:</label>
                <input type="text" name="tac_gia">
                <label>🏢 Nhà xuất bản:</label>
                <input type="text" name="nxb">
                <label>📅 Năm xuất bản:</label>
                <input type="number" name="nam_xb">
                <input type="submit" value="Gửi bằng POST">
            </form>

            <?php
            if (!empty($_POST['ten_sach'])) {
                echo "<h3>Kết quả (POST)</h3>
                      <table>
                        <tr><th>Tên sách</th><th>Tác giả</th><th>Nhà xuất bản</th><th>Năm xuất bản</th></tr>
                        <tr>
                            <td>{$_POST['ten_sach']}</td>
                            <td>{$_POST['tac_gia']}</td>
                            <td>{$_POST['nxb']}</td>
                            <td>{$_POST['nam_xb']}</td>
                        </tr>
                      </table>";
            }
            ?>
        </div>
    </div>
</body>
</html>
