<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        // إنشاء جلسة
        session_start();
        $_SESSION['username'] = $username;
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// دالة تسجيل مستخدم
function register($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $username, $password, $email);
    if ($stmt->execute()) {
        return json_encode(array('status' => 'success'));
    } else {
        return json_encode(array('status' => 'failed'));
    }
}

// دالة جلب جلسة
function get_session() {
    session_start();
    if (isset($_SESSION['username'])) {
        return json_encode(array('username' => $_SESSION['username']));
    } else {
        return json_encode(array('status' => 'not logged in'));
    }
}

// دالة حذف جلسة
function delete_session() {
    session_start();
    unset($_SESSION['username']);
    session_destroy();
    return json_encode(array('status' => 'success'));
}

// التعامل مع الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        echo login($_POST['username'], $_POST['password']);
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        echo register($_POST['username'], $_POST['password'], $_POST['email']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'get_session') {
        echo get_session();
    } elseif (isset($_GET['action']) && $_GET['action'] == 'delete_session') {
        echo delete_session();
    }
}
?>