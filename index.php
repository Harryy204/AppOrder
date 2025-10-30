<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ứng dụng đặt hàng</title>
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
        .container {
            padding: 15px;
        }
        .container h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }
        .item {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 12px;
            margin-bottom: 15px;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }
        .item:hover {
            transform: translateY(-5px);
        }
        .item img {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            margin-right: 15px;
            object-fit: cover;
        }
        .item-details {
            flex-grow: 1;
        }
        .item-details h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 5px;
        }
        .item-details p {
            font-size: 14px;
            color: #777;
        }
        .item button {
            background: #28a745;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 20px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .item button:hover {
            background: #218838;
        }
        .detail-page {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            padding: 20px;
            box-sizing: border-box;
            overflow-y: auto;
            z-index: 200;
        }
        .detail-page .close-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .detail-page img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }
        .detail-page h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }
        .detail-page p {
            font-size: 16px;
            color: #777;
            margin-bottom: 20px;
        }
        .detail-page label {
            display: block;
            margin: 10px 0 5px;
            font-size: 14px;
            color: #555;
        }
        .detail-page input, .detail-page textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        .quantity {
            display: flex;
            align-items: center;
            margin: 15px 0;
        }
        .quantity button {
            background: #28a745;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 20px;
            cursor: pointer;
            margin: 0 10px;
        }
        .quantity span {
            font-size: 18px;
            color: #333;
        }
        .detail-page .order-btn {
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
        .detail-page .order-btn:hover {
            background: #218838;
        }
        .history-page {
            padding: 15px;
        }
        .history-page h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }
        .order {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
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
        @media (max-width: 480px) {
            .tabs button {
                padding: 8px 10px;
                font-size: 12px;
            }
            .container h2, .history-page h2 {
                font-size: 20px;
            }
            .item {
                padding: 10px;
            }
            .item img {
                width: 60px;
                height: 60px;
            }
            .item-details h3 {
                font-size: 16px;
            }
            .item-details p {
                font-size: 12px;
            }
            .detail-page img {
                height: 200px;
            }
            .detail-page h2 {
                font-size: 20px;
            }
            .detail-page .order-btn {
                font-size: 14px;
            }
            .order h3 {
                font-size: 16px;
            }
            .order p {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
        header('Location: login.php');
        exit;
    }
    require 'db_connect.php';
    ?>
    <div class="tabs">
        <button onclick="showMain()">Đặt hàng</button>
        <button onclick="showHistory()">Lịch sử đơn hàng</button>
        <button onclick="window.location.href='logout.php'">Đăng xuất</button>
    </div>

    <!-- Trang chính -->
    <div class="container" id="main-page">
        <h2>FOR YOU</h2>
        <?php
        $stmt = $pdo->query("SELECT * FROM items");
        while ($item = $stmt->fetch()) {
            echo '<div class="item">';
            echo '<img src="' . htmlspecialchars($item['image']) . '" alt="Món ăn">';
            echo '<div class="item-details">';
            echo '<h3>' . htmlspecialchars($item['name']) . '</h3>';
            echo '<p>' . number_format($item['price']) . 'đ</p>';
            echo '</div>';
            echo '<button onclick="showDetail(' . $item['id'] . ', \'' . htmlspecialchars($item['name']) . '\', ' . $item['price'] . ', \'' . htmlspecialchars($item['image']) . '\')">+</button>';
            echo '</div>';
        }
        ?>
    </div>

    <!-- Trang chi tiết món ăn -->
    <div class="detail-page" id="detail-page">
        <button class="close-btn" onclick="closeDetail()">X</button>
        <img src="" id="detail-image" alt="Món ăn">
        <h2 id="detail-name"></h2>
        <p id="detail-price"></p>
        <form id="order-form" method="POST" action="">
            <label for="quantity">Số lượng</label>
            <div class="quantity">
                <button type="button" onclick="changeQuantity(-1)">-</button>
                <span id="quantity">1</span>
                <button type="button" onclick="changeQuantity(1)">+</button>
            </div>
            <label for="address">Địa chỉ</label>
            <input type="text" id="address" name="address" required>
            <label for="note">Ghi chú</label>
            <textarea id="note" name="note" placeholder="Add your request"></textarea>
            <input type="hidden" id="item-id" name="item_id">
            <input type="hidden" id="item-quantity" name="item_quantity">
            <button type="submit" class="order-btn">Đặt ngay</button>
        </form>
    </div>

    <!-- Trang lịch sử đơn hàng -->
    <div class="history-page" id="history-page" style="display: none;">
        <h2>Lịch sử đơn hàng</h2>
        <div id="orders-list">
            <?php
            $user_id = $_SESSION['user_id'];
            $stmt = $pdo->prepare("
                SELECT o.*, i.name as item_name, i.price as item_price 
                FROM orders o 
                JOIN items i ON o.item_id = i.id 
                WHERE o.user_id = ? 
                ORDER BY o.created_at DESC
            ");
            $stmt->execute([$user_id]);
            $orders = $stmt->fetchAll();
            if ($orders) {
                foreach ($orders as $index => $order) {
                    echo "<div class='order'>";
                    echo "<h3>Đơn hàng #" . ($index + 1) . " - " . $order['created_at'] . "</h3>";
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
    </div>

    <script>
        let currentQuantity = 1;

        function showDetail(itemId, name, price, image) {
            document.getElementById('main-page').style.display = 'none';
            document.getElementById('history-page').style.display = 'none';
            document.getElementById('detail-page').style.display = 'block';
            document.getElementById('detail-name').textContent = name;
            document.getElementById('detail-price').textContent = price.toLocaleString() + 'đ';
            document.getElementById('detail-image').src = image;
            document.getElementById('item-id').value = itemId;
            currentQuantity = 1;
            document.getElementById('quantity').textContent = currentQuantity;
            document.getElementById('item-quantity').value = currentQuantity;
        }

        function closeDetail() {
            document.getElementById('main-page').style.display = 'block';
            document.getElementById('detail-page').style.display = 'none';
        }

        function changeQuantity(change) {
            currentQuantity = Math.max(1, currentQuantity + change);
            document.getElementById('quantity').textContent = currentQuantity;
            document.getElementById('item-quantity').value = currentQuantity;
        }

        function showMain() {
            document.getElementById('main-page').style.display = 'block';
            document.getElementById('history-page').style.display = 'none';
            document.getElementById('detail-page').style.display = 'none';
        }

        function showHistory() {
            document.getElementById('main-page').style.display = 'none';
            document.getElementById('history-page').style.display = 'block';
            document.getElementById('detail-page').style.display = 'none';
        }
    </script>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $item_id = $_POST['item_id'];
        $quantity = $_POST['item_quantity'];
        $address = $_POST['address'];
        $note = $_POST['note'];
        $user_id = $_SESSION['user_id'];

        $stmt = $pdo->prepare("SELECT price FROM items WHERE id = ?");
        $stmt->execute([$item_id]);
        $item = $stmt->fetch();
        $total = $item['price'] * $quantity;

        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, item_id, quantity, total, address, note, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$user_id, $item_id, $quantity, $total, $address, $note]);

        echo "<script>alert('Đặt hàng thành công!'); window.location.href='index.php';</script>";
    }
    ?>
</body>
</html>