<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع التعليقات
function get_all_comments() {
    // استعلام لجلب جميع التعليقات
    $query = "SELECT * FROM comment";
    $result = $conn->query($query);
    $comments = array();
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }
    return json_encode($comments);
}

// دالة إضافة تعليق
function add_comment($post_id, $content) {
    // استعلام لإضافة تعليق جديد
    $query = "INSERT INTO comment (post_id, content) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $post_id, $content);
    if ($stmt->execute()) {
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// دالة تحديث تعليق
function update_comment($id, $content) {
    // استعلام لتحديث تعليق
    $query = "UPDATE comment SET content = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $content, $id);
    if ($stmt->execute()) {
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// دالة حذف تعليق
function delete_comment($id) {
    // استعلام لحذف تعليق
    $query = "DELETE FROM comment WHERE id = ?";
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
    if (isset($_GET['action']) && $_GET['action'] == 'get_all_comments') {
        echo get_all_comments();
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_comment') {
        echo add_comment($_POST['post_id'], $_POST['content']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_GET['action']) && $_GET['action'] == 'update_comment') {
        echo update_comment($_GET['id'], $_GET['content']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete_comment') {
        echo delete_comment($_GET['id']);
    }
}
?>