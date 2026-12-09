<?php
# Задание 6: один файл — пространство имён University и три подпространства.
# Несколько пространств в одном файле пишутся блоками в фигурных скобках.

# Пространство University — функции
namespace University {
    function welcome($name)
    {
        return "Добро пожаловать в университет, $name!";
    }

    function currentNamespace()
    {
        return __NAMESPACE__;   // имя текущего пространства
    }
}

# Подпространство University\Students — класс Student
namespace University\Students {
    class Student
    {
        private $name;
        private $group;

        public function __construct($name, $group)
        {
            $this->name = $name;
            $this->group = $group;
        }

        public function info()
        {
            return "Студент {$this->name}, группа {$this->group}";
        }
    }
}

# Подпространство University\Teachers — класс Teacher
namespace University\Teachers {
    class Teacher
    {
        private $name;
        private $subject;

        public function __construct($name, $subject)
        {
            $this->name = $name;
            $this->subject = $subject;
        }

        public function info()
        {
            return "Преподаватель {$this->name}, предмет «{$this->subject}»";
        }
    }
}

# Подпространство University\Courses — класс Course
namespace University\Courses {
    class Course
    {
        private $title;
        private $hours;

        public function __construct($title, $hours)
        {
            $this->title = $title;
            $this->hours = $hours;
        }

        public function info()
        {
            return "Курс «{$this->title}», {$this->hours} ч.";
        }
    }
}
