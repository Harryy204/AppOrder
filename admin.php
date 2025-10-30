<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f7fa;
        }
        .tabs {
            display: flex;
            justify-content: space-around;
            background: white;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .tabs button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .tabs button:hover {
            background: #218838;
        }
        h2 {
            font-size: 24px;
            color: #333;
            margin: 20px 15px;
        }
        .order {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin: 0 15px 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        .order h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }
        .order p {
            font-size: 14px;
            color: #555;
            margin: 5px 0;
        }
        .notification {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff4444;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 200;
        }
        @media (max-width: 480px) {
            .tabs button {
                padding: 8px 10px;
                font-size: 12px;
            }
            h2 {
                font-size: 20px;
            }
            .order {
                padding: 10px;
                margin: 0 10px 10px;
            }
            .order h3 {
                font-size: 16px;
            }
            .order p {
                font-size: 12px;
            }
            .notification {
                top: 10px;
                right: 10px;
                padding: 8px 15px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: login.php');
        exit;
    }
    require 'db_connect.php';
    ?>
    <div class="tabs">
        <button onclick="window.location.href='admin.php'">Quản lý đơn hàng</button>
        <button onclick="window.location.href='manage_items.php'">Quản lý món ăn</button>
        <button onclick="window.location.href='logout.php'">Đăng xuất</button>
    </div>

    <h2>Đơn hàng</h2>
    <div id="orders-list">
        <?php
        $stmt = $pdo->query("
            SELECT o.*, u.username, i.name as item_name, i.price as item_price 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            JOIN items i ON o.item_id = i.id 
            ORDER BY o.created_at DESC
        ");
        $orders = $stmt->fetchAll();
        if ($orders) {
            foreach ($orders as $index => $order) {
                echo "<div class='order'>";
                echo "<h3>Đơn hàng #" . ($index + 1) . " - " . $order['created_at'] . "</h3>";
                echo "<p><strong>Khách hàng:</strong> " . htmlspecialchars($order['username']) . "</p>";
                echo "<p><strong>Món:</strong> " . htmlspecialchars($order['item_name']) . "</p>";
                echo "<p><strong>Giá:</strong> " . number_format($order['item_price']) . "đ</p>";
                echo "<p><strong>Số lượng:</strong> " . $order['quantity'] . "</p>";
                echo "<p><strong>Tổng tiền:</strong> " . number_format($order['total']) . "đ</p>";
                echo "<p><strong>Địa chỉ:</strong> " . htmlspecialchars($order['address']) . "</p>";
                echo "<p><strong>Ghi chú:</strong> " . htmlspecialchars($order['note'] ?? '') . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align: center; color: #777; margin: 20px;'>Chưa có đơn hàng nào.</p>";
        }
        ?>
    </div>

    <div class="notification" id="notification">Có đơn hàng mới!</div>
    <audio id="notification-sound" src="https://www.soundjay.com/buttons/beep-01a.mp3"></audio>

    <script>
        let lastOrderCount = <?php echo count($orders); ?>;

        function checkForNewOrders() {
            fetch('check_orders.php')
                .then(response => response.json())
                .then(data => {
                    if (data.orderCount > lastOrderCount) {
                        lastOrderCount = data.orderCount;
                        document.getElementById('notification').style.display = 'block';
                        document.getElementById('notification-sound').play();
                        setTimeout(() => {
                            document.getElementById('notification').style.display = 'none';
                        }, 3000);
                        location.reload();
                    }
                });
        }

        setInterval(checkForNewOrders, 5000);
    </script>
</body>
</html>