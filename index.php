<?php

$days = 288;
$message = 'Все возвращаются на учебу!';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Лабораторная работа 2</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.5; }
        .box { border: 1px solid #999; padding: 12px; max-width: 700px; }
    </style>
</head>
<body>
    <h1>Лабораторная работа 2. Первая программа на PHP</h1>
    <p><strong>Выполнила:</strong> Metelska Daniela, группа I2402</p>

    <div class="box">
        <?php
        echo 'Привет, мир!';
        echo '<br>';
        echo 'Вывод через echo';
        echo '<br>';
        print 'Вывод через print';
        echo '<br><br>';
        echo 'Days: ' . $days . '<br>';
        echo "Message: $message<br>";
        ?>
    </div>
</body>
</html>

