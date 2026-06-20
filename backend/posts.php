<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع المنشورات
function get_all_posts() {
    // استعلام لجلب جميع المنشورات
    $query = "SELECT * FROM post";
    $result = $conn->query($query);
    $posts = array();
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
    return json_encode($posts);
}

// دالة إضافة منشور
function add_post($title, $content) {
    // استعلام لإضافة منشور جديد
    $query = "INSERT INTO post (title, content) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $title, $content);
    if ($stmt->execute()) {
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// دالة تحديث منشور
function update_post($id, $title, $content) {
    // استعلام لتحديث منشور
    $query = "UPDATE post SET title = ?, content = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $title, $content, $id);
    if ($stmt->execute()) {
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// دالة حذف منشور
function delete_post($id) {
    // استعلام لحذف منشور
    $query = "DELETE FROM post WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// التعامل مع الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_all_posts') {
        echo get_all_posts();
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_post') {
        echo add_post($_POST['title'], $_POST['content']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_GET['action']) && $_GET['action'] == 'update_post') {
        echo update_post($_GET['id'], $_GET['title'], $_GET['content']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete_post') {
        echo delete_post($_GET['id']);
    }
}
?>