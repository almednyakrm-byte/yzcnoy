<?php
// استدعاء API لجلب التعليقات
$comments = json_decode(file_get_contents('https://example.com/comments.php'), true);
?>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة التعليقات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة التعليقات</h1>
        <ul>
            <?php foreach ($comments as $comment) { ?>
                <li>
                    <?php echo $comment['text']; ?>
                </li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API لجلب التعليقات بشكل ديناميكي
        fetch('https://example.com/comments.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>