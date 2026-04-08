<?php 

    class Student {

        public static $grades = ['SD', 'SMP', 'SMA'];
        private static $totalstudents = 0;

        public static function motto(){
            return "learn PHP OOP";
        }
        
        public static function count(){
            return self::$totalstudents;
        }

        public static function addStudent(){
            return self::$totalstudents++;
        }



    }

        echo Student::$grades[1] . "<br>";
        echo Student::motto() . "<br>";

        echo Student::count() . "<br>";
        Student::addStudent();
        echo Student::count() . "<br>";


        class PartTimeStudent extends Student{

        }

        echo Student::$grades[0] . "<br>";
        echo Student::motto() . "<br>";

        PartTimeStudent::$grades[] = 'Alumni';
        echo implode (', ', Student::$grades);


?>