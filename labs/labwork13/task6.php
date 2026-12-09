<?php
require_once "task6_lib.php";   // подключить файл с пространствами имён

use University\Students\Student;              // дальше можно писать просто Student
use University\Teachers\Teacher as Lecturer;  // псевдоним: Teacher будет называться Lecturer
use function University\welcome;              // импорт функции — со словом function
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 6</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 6. Пространства имён</h1>
    <p>Классы и функции описаны в файле <code>task6_lib.php</code>, а вызываются здесь, в <code>task6.php</code>.</p>

    <h2>Полным именем, без use</h2>
    <pre><?php
    $course = new \University\Courses\Course("Высокоуровневые языки программирования", 120);
    echo $course->info(), "\n";
    echo \University\currentNamespace();
    ?></pre>

    <h2>Через use</h2>
    <pre><?php
    $student = new Student("Иван Петров", "ПИ-21");
    echo $student->info(), "\n";

    $teacher = new Lecturer("Анна Смирнова", "PHP");
    echo $teacher->info(), "\n";

    echo welcome("Иван");
    ?></pre>

    <h2>Полные имена классов — Имя::class</h2>
    <pre><?php
    echo "Student::class  = ", Student::class, "\n";
    echo "Lecturer::class = ", Lecturer::class, "\n";
    echo "get_class(\$course) = ", get_class($course);
    ?></pre>
</body>

</html>
