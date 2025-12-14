<?php
include("../connect.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM banners WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $banner = $result->fetch_assoc();
    $stmt->close();

    if ($banner) {
        echo json_encode($banner);
    } else {
        echo json_encode(['error' => 'Banner not found']);
    }
} else {
    echo json_encode(['error' => 'No ID provided']);
}
?>