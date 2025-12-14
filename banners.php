<?php
session_start();
include("../connect.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle form submissions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_banner'])) {
        $title = trim($_POST['title']);
        $image = trim($_POST['image']);
        $link = trim($_POST['link']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $conn->prepare("INSERT INTO banners (title, image, link, is_active) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $title, $image, $link, $is_active);
        if ($stmt->execute()) {
            $message = 'Banner added successfully.';
        } else {
            $message = 'Error adding banner.';
        }
        $stmt->close();
    } elseif (isset($_POST['edit_banner'])) {
        $id = intval($_POST['id']);
        $title = trim($_POST['title']);
        $image = trim($_POST['image']);
        $link = trim($_POST['link']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $conn->prepare("UPDATE banners SET title=?, image=?, link=?, is_active=? WHERE id=?");
        $stmt->bind_param('sssii', $title, $image, $link, $is_active, $id);
        if ($stmt->execute()) {
            $message = 'Banner updated successfully.';
        } else {
            $message = 'Error updating banner.';
        }
        $stmt->close();
    } elseif (isset($_POST['delete_banner'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM banners WHERE id=?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $message = 'Banner deleted successfully.';
        } else {
            $message = 'Error deleting banner.';
        }
        $stmt->close();
    }
}

// Get banners
$banners = $conn->query("SELECT * FROM banners ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Banners - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background: #343a40; color: white; padding: 20px; }
        .admin-sidebar h3 { margin-top: 0; }
        .admin-sidebar ul { list-style: none; padding: 0; }
        .admin-sidebar li { margin-bottom: 10px; }
        .admin-sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-radius: 4px; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: #495057; }
        .admin-main { flex: 1; padding: 20px; }
        .form-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .checkbox-group { display: flex; align-items: center; }
        .checkbox-group input { width: auto; margin-right: 8px; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .table th { background: #f8f9fa; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8em; }
        .status-active { background: #28a745; color: white; }
        .status-inactive { background: #6c757d; color: white; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .banner-preview { max-width: 200px; max-height: 100px; object-fit: cover; border-radius: 4px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 10% auto; padding: 20px; border-radius: 8px; width: 90%; max-width: 500px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h3>Admin Panel</h3>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="banners.php" class="active">Banners</a></li>
                <li><a href="content.php">Content</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="admin-main">
            <h1>Manage Banners</h1>

            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'success') !== false ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <h2>Add New Banner</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title">
                    </div>
                    <div class="form-group">
                        <label for="image">Image URL</label>
                        <input type="url" id="image" name="image" placeholder="https://example.com/banner.jpg">
                    </div>
                    <div class="form-group">
                        <label for="link">Link URL</label>
                        <input type="url" id="link" name="link" placeholder="https://example.com">
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="is_active" name="is_active" checked>
                        <label for="is_active">Active</label>
                    </div>
                    <br>
                    <button type="submit" name="add_banner" class="btn btn-primary">Add Banner</button>
                </form>
            </div>

            <div class="form-section">
                <h2>Existing Banners</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Link</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($banner = $banners->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $banner['id']; ?></td>
                                <td><?php echo htmlspecialchars($banner['title'] ?? ''); ?></td>
                                <td>
                                    <?php if ($banner['image']): ?>
                                        <img src="<?php echo htmlspecialchars($banner['image']); ?>" alt="Banner" class="banner-preview">
                                    <?php else: ?>
                                        No image
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($banner['link'] ?? ''); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $banner['is_active'] ? 'active' : 'inactive'; ?>">
                                        <?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <button onclick="editBanner(<?php echo $banner['id']; ?>)" class="btn btn-secondary">Edit</button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $banner['id']; ?>">
                                        <button type="submit" name="delete_banner" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Edit Banner</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="id" id="editId">
                <div class="form-group">
                    <label for="editTitle">Title</label>
                    <input type="text" id="editTitle" name="title">
                </div>
                <div class="form-group">
                    <label for="editImage">Image URL</label>
                    <input type="url" id="editImage" name="image">
                </div>
                <div class="form-group">
                    <label for="editLink">Link URL</label>
                    <input type="url" id="editLink" name="link">
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="editIsActive" name="is_active">
                    <label for="editIsActive">Active</label>
                </div>
                <br>
                <button type="submit" name="edit_banner" class="btn btn-primary">Update Banner</button>
                <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function editBanner(id) {
            fetch(`get_banner.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editId').value = data.id;
                    document.getElementById('editTitle').value = data.title;
                    document.getElementById('editImage').value = data.image;
                    document.getElementById('editLink').value = data.link;
                    document.getElementById('editIsActive').checked = data.is_active == 1;
                    document.getElementById('editModal').style.display = 'block';
                });
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
</body>
</html>