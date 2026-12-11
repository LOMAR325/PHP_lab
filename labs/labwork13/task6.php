<?php
require_once "task6_lib.php";

use University\Students\Student;
use University\Teachers\Teacher as Lecturer;
use function University\welcome;
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 6</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 6</h1>

    <h2>Полное имя</h2>
    <pre><?php
    $course = new \University\Courses\Course("Высокоуровневые языки программирования", 120);
    echo $course->info(), "\n";
    echo \University\currentNamespace();
    ?></pre>

    <h2>use</h2>
    <pre><?php
    $student = new Student("Иван Петров", "ПИ-21");
    echo $student->info(), "\n";

    $teacher = new Lecturer("Анна Смирнова", "PHP");
    echo $teacher->info(), "\n";

    echo welcome("Иван");
    ?></pre>

    <h2>::class</h2>
    <pre><?php
    echo "Student::class  = ", Student::class, "\n";
    echo "Lecturer::class = ", Lecturer::class, "\n";
    echo "get_class(\$course) = ", get_class($course);
    ?></pre>
</body>

</html>
