<?php
// استدعاء API لجلب الأقسام
$categories = json_decode(file_get_contents('https://example.com/categories.php'), true);
?>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الأقسام</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة الأقسام</h1>
        <ul>
            <?php foreach ($categories as $category) { ?>
                <li>
                    <?php echo $category['name']; ?>
                </li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API لجلب الأقسام بشكل ديناميكي
        fetch('https://example.com/categories.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>