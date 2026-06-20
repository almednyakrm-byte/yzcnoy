<?php
// استدعاء API لجلب تفاصيل المنشور
$postId = $_GET['id'];
$post = json_decode(file_get_contents('https://example.com/posts.php?id=' . $postId), true);
?>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المنشور</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4"><?php echo $post['title']; ?></h1>
        <p><?php echo $post['content']; ?></p>
    </div>
    <script>
        // استدعاء API لجلب تفاصيل المنشور بشكل ديناميكي
        fetch('https://example.com/posts.php?id=' + <?php echo $postId; ?>)
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>