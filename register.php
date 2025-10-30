<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            padding: 20px;
        }
        .register-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .register-container h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }
        .register-container label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-size: 14px;
            color: #555;
        }
        .register-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .register-container input:focus {
            border-color: #28a745;
            outline: none;
        }
        .register-container button {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .register-container button:hover {
            background: #218838;
        }
        .error, .success {
            margin: 10px 0;
            font-size: 14px;
        }
        .error {
            color: #dc3545;
        }
        .success {
            color: #28a745;
        }
        .link {
            margin-top: 15px;
            font-size: 14px;
        }
        .link a {
            color: #28a745;
            text-decoration: none;
            font-weight: bold;
        }
        .link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .register-container {
                padding: 20px;
            }
            .register-container h2 {
                font-size: 24px;
            }
            .register-container button {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Đăng ký</h2>
        <form method="POST" action="">
            <label for="username">Tên đăng nhập</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" required>
            <label for="confirm_password">Xác nhận mật khẩu</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <button type="submit">Đăng ký</button>
        </form>
        <div class="link">
            <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require 'db_connect.php';

            $username = $_POST['username'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Kiểm tra mật khẩu khớp
            if ($password !== $confirm_password) {
                echo '<p class="error">Mật khẩu không khớp!</p>';
                exit;
            }

            // Kiểm tra tên đăng nhập đã tồn tại
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                echo '<p class="error">Tên đăng nhập đã tồn tại!</p>';
                exit;
            }

            // Mã hóa mật khẩu và lưu vào cơ sở dữ liệu
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            $stmt->execute([$username, $hashed_password]);

            echo '<p class="success">Đăng ký thành công! <a href="login.php">Đăng nhập ngay</a></p>';
        }
        ?>
    </div>
</body>
</html>