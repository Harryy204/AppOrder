<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý món ăn</title>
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
        .item-list {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin: 0 15px 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
        }
        .item-list img {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            margin-right: 15px;
            object-fit: cover;
        }
        .item-list .info {
            flex-grow: 1;
        }
        .item-list h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 5px;
        }
        .item-list p {
            font-size: 14px;
            color: #555;
            margin: 5px 0;
        }
        .item-list .actions {
            display: flex;
            gap: 10px;
        }
        .item-list button {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .item-list button:hover {
            background: #218838;
        }
        .item-list .delete-btn {
            background: #dc3545;
        }
        .item-list .delete-btn:hover {
            background: #c82333;
        }
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin: 0 15px 20px;
        }
        .form-container h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }
        .form-container label {
            display: block;
            margin: 10px 0 5px;
            font-size: 14px;
            color: #555;
        }
        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        .form-container button {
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
        .form-container button:hover {
            background: #218838;
        }
        .success, .error {
            text-align: center;
            margin: 10px 0;
            font-size: 14px;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 200;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .modal-content p {
            font-size: 16px;
            color: #333;
            margin-bottom: 20px;
        }
        .modal-content button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 0 10px;
            font-size: 14px;
        }
        .modal-content .confirm-btn {
            background: #dc3545;
            color: white;
        }
        .modal-content .confirm-btn:hover {
            background: #c82333;
        }
        .modal-content .cancel-btn {
            background: #28a745;
            color: white;
        }
        .modal-content .cancel-btn:hover {
            background: #218838;
        }
        @media (max-width: 480px) {
            .tabs button {
                padding: 8px 10px;
                font-size: 12px;
            }
            h2 {
                font-size: 20px;
            }
            .item-list {
                flex-direction: column;
                align-items: flex-start;
                padding: 10px;
                margin: 0 10px 10px;
            }
            .item-list img {
                width: 60px;
                height: 60px;
                margin-bottom: 10px;
            }
            .item-list h3 {
                font-size: 16px;
            }
            .item-list p {
                font-size: 12px;
            }
            .item-list .actions {
                width: 100%;
                justify-content: space-between;
            }
            .item-list button {
                padding: 6px 10px;
                font-size: 12px;
            }
            .form-container {
                padding: 15px;
                margin: 0 10px 15px;
            }
            .form-container h2 {
                font-size: 18px;
            }
            .form-container button {
                font-size: 14px;
            }
            .modal-content {
                padding: 15px;
            }
            .modal-content p {
                font-size: 14px;
            }
            .modal-content button {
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

    // Kiểm tra quyền chi tiết cho từng hành động
    function checkAdminPermission() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die('<p class="error">Bạn không có quyền thực hiện hành động này!</p>');
        }
    }

    // Hàm xử lý upload file
    function uploadImage($file) {
        $target_dir = "uploads/";
        $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $new_file_name = uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_file_name;

        // Kiểm tra loại file
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_extension, $allowed_types)) {
            return ["error" => "Chỉ hỗ trợ file JPG, JPEG, PNG, GIF!"];
        }

        // Kiểm tra kích thước file (giới hạn 5MB)
        if ($file["size"] > 5 * 1024 * 1024) {
            return ["error" => "File quá lớn, tối đa 5MB!"];
        }

        // Upload file
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return ["path" => $target_file];
        } else {
            return ["error" => "Lỗi khi upload file!"];
        }
    }

    // Xử lý thêm món ăn
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
        checkAdminPermission();
        $name = $_POST['name'];
        $price = $_POST['price'];

        if (empty($_FILES['image']['name'])) {
            echo '<p class="error">Vui lòng chọn hình ảnh!</p>';
        } else {
            $upload_result = uploadImage($_FILES['image']);
            if (isset($upload_result['error'])) {
                echo '<p class="error">' . $upload_result['error'] . '</p>';
            } else {
                $image_path = $upload_result['path'];
                $stmt = $pdo->prepare("INSERT INTO items (name, price, image) VALUES (?, ?, ?)");
                $stmt->execute([$name, $price, $image_path]);
                echo '<p class="success">Thêm món ăn thành công!</p>';
            }
        }
    }

    // Xử lý chỉnh sửa món ăn
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
        checkAdminPermission();
        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];

        $stmt = $pdo->prepare("SELECT image FROM items WHERE id = ?");
        $stmt->execute([$id]);
        $old_item = $stmt->fetch();

        if (!empty($_FILES['image']['name'])) {
            $upload_result = uploadImage($_FILES['image']);
            if (isset($upload_result['error'])) {
                echo '<p class="error">' . $upload_result['error'] . '</p>';
                exit;
            }
            $image_path = $upload_result['path'];
            if (file_exists($old_item['image'])) {
                unlink($old_item['image']);
            }
        } else {
            $image_path = $old_item['image'];
        }

        $stmt = $pdo->prepare("UPDATE items SET name = ?, price = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $price, $image_path, $id]);
        echo '<p class="success">Chỉnh sửa món ăn thành công!</p>';
    }

    // Xử lý xóa món ăn
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
        checkAdminPermission();
        $id = $_POST['id'];

        $stmt = $pdo->prepare("SELECT image FROM items WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();

        if (file_exists($item['image'])) {
            unlink($item['image']);
        }

        $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
        $stmt->execute([$id]);

        echo '<p class="success">Xóa món ăn thành công!</p>';
    }
    ?>
    <div class="tabs">
        <button onclick="window.location.href='admin.php'">Quản lý đơn hàng</button>
        <button onclick="window.location.href='manage_items.php'">Quản lý món ăn</button>
        <button onclick="window.location.href='logout.php'">Đăng xuất</button>
    </div>

    <h2>Quản lý món ăn</h2>

    <!-- Form thêm món ăn -->
    <div class="form-container">
        <h2>Thêm món ăn mới</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <label for="name">Tên món ăn</label>
            <input type="text" id="name" name="name" required>
            <label for="price">Giá (VNĐ)</label>
            <input type="number" id="price" name="price" required>
            <label for="image">Hình ảnh</label>
            <input type="file" id="image" name="image" accept="image/*" required>
            <button type="submit">Thêm món</button>
        </form>
    </div>

    <!-- Danh sách món ăn -->
    <div id="items-list">
        <?php
        $stmt = $pdo->query("SELECT * FROM items ORDER BY id DESC");
        $items = $stmt->fetchAll();
        if ($items) {
            foreach ($items as $item) {
                echo '<div class="item-list">';
                echo '<img src="' . htmlspecialchars($item['image']) . '" alt="' . htmlspecialchars($item['name']) . '">';
                echo '<div class="info">';
                echo '<h3>' . htmlspecialchars($item['name']) . '</h3>';
                echo '<p><strong>Giá:</strong> ' . number_format($item['price']) . 'đ</p>';
                echo '</div>';
                echo '<div class="actions">';
                echo '<button onclick="showEditForm(' . $item['id'] . ', \'' . htmlspecialchars($item['name']) . '\', ' . $item['price'] . ', \'' . htmlspecialchars($item['image']) . '\')">Chỉnh sửa</button>';
                echo '<button class="delete-btn" onclick="showDeleteModal(' . $item['id'] . ')">Xóa</button>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p style="text-align: center; color: #777; margin: 20px;">Chưa có món ăn nào.</p>';
        }
        ?>
    </div>

    <!-- Form chỉnh sửa món ăn (ẩn mặc định) -->
    <div class="form-container" id="edit-form" style="display: none;">
        <h2>Chỉnh sửa món ăn</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="edit-id" name="id">
            <label for="edit-name">Tên món ăn</label>
            <input type="text" id="edit-name" name="name" required>
            <label for="edit-price">Giá (VNĐ)</label>
            <input type="number" id="edit-price" name="price" required>
            <label for="edit-image">Hình ảnh (chọn file mới nếu muốn thay đổi)</label>
            <input type="file" id="edit-image" name="image" accept="image/*">
            <button type="submit">Cập nhật</button>
        </form>
    </div>

    <!-- Modal xác nhận xóa -->
    <div class="modal" id="delete-modal">
        <div class="modal-content">
            <p>Bạn có chắc chắn muốn xóa món ăn này?</p>
            <form method="POST" action="" id="delete-form">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" id="delete-id" name="id">
                <button type="submit" class="confirm-btn">Xóa</button>
                <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Hủy</button>
            </form>
        </div>
    </div>

    <script>
        function showEditForm(id, name, price, image) {
            document.getElementById('edit-form').style.display = 'block';
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-name').value = name;
            document.getElementById('edit-price').value = price;
            window.scrollTo(0, document.getElementById('edit-form').offsetTop);
        }

        function showDeleteModal(id) {
            document.getElementById('delete-modal').style.display = 'flex';
            document.getElementById('delete-id').value = id;
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').style.display = 'none';
        }
    </script>
</body>
</html>