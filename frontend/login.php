<?php
// استدعاء API لتنفيذ عملية تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $response = json_decode(file_get_contents('https://example.com/auth.php?username=' . $username . '&password=' . $password), true);
    if ($response['success']) {
        // تسجيل الدخول بنجاح
        header('Location: index.php');
        exit;
    }
}
?>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تسجيل الدخول</h1>
        <form action="" method="post">
            <label for="username" class="block text-gray-700 text-sm font-bold mb-2">اسم المستخدم</label>
            <input type="text" id="username" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">كلمة المرور</label>
            <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل الدخول</button>
        </form>
    </div>
    <script>
        // استدعاء API لتنفيذ عملية تسجيل الدخول بشكل ديناميكي
        const loginForm = document.querySelector('form');
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.querySelector('#username').value;
            const password = document.querySelector('#password').value;
            fetch('https://example.com/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            })
                .then(response => response.json())
                .then(data => console.log(data));
        });
    </script>
</body>
</html>