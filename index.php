<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практична робота №3 - PHP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f8f9fa; color: #333; line-height: 1.6; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { color: #4f46e5; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
        h3 { color: #1f2937; margin-top: 25px; }
        ul, ol { background: #f3f4f6; padding: 20px 40px; border-radius: 8px; list-style-position: inside; }
        li { margin-bottom: 8px; font-size: 1.1rem; }
    </style>
</head>
<body>

    <div class="container">
        <h1><?php echo "Практична робота №3"; ?></h1>
        <p><strong><?php echo "Hello world! Вітаю на моєму першому PHP-сайті."; ?></strong></p>

        <hr>

        <h2>Списки, згенеровані за допомогою PHP:</h2>

        <?php

        $mySkills = [
            "Верстка вебсторінок за допомогою HTML5",
            "Стилізація елементів та адаптивність через CSS3",
            "Створення макетів та UI/UX дизайну у Figma",
            "Розробка логіки та скриптів мовою Python",
            "Контроль версій проєкту за допомогою Git та GitHub"
        ];

        $developmentTools = [
            "Редактор коду PyCharm / VS Code",
            "Локальний вебсервер Laravel Herd",
            "Система керування базами даних MySQL",
            "Консоль Git Bash",
            "Браузер Google Chrome для дебагу"
        ];


        echo "<h3>Мої Навички (Цикл foreach):</h3>";
        echo "<ul>";
        foreach ($mySkills as $skill) {
            echo "<li>" . $skill . "</li>";
        }
        echo "</ul>";


        echo "<h3>Інструменти розробника (Цикл for):</h3>";
        echo "<ol>";
        for ($i = 0; $i < count($developmentTools); $i++) {
            echo "<li>" . $developmentTools[$i] . "</li>";
        }
        echo "</ol>";
        ?>
    </div>

</body>
</html>

