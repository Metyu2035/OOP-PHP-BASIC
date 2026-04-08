<?php 

    class Student 
    {
        public static $instanceCount = 0;


        public $total;
        public $target;

        public function __construct($total, $target)
        {
            self::$instanceCount++;
            $this->total = $total;
            $this->target = $target;
        }

        public function __destruct()
        {

            echo "Good Bye!";
        }

    }

    class Elementary extends Student 
    {
        public $total = 3;
        public $target = 4;
    }

    class Junior extends Student
    {
        public $total = 2;
        public $target = 3;
    }

    class Senior extends Student
    {
        public $total = 4;
        public $target = 1;
    }

    $elementary = new Elementary(2, 4);
    echo "Elementary: {$elementary->total} <br>";
    echo "Target: {$elementary->target} <br>";

    $junior = new Junior(3, 1);
    echo "Junior: {$junior->total} <br>";
    echo "Target: {$junior->target} <br>";

    unset($elementary);


    $senior = new Senior(4, 2);
    echo "Senior: {$senior->total} <br>";
    echo "Target: {$senior->target} <br>";


    echo "Intance Count: " . Student::$instanceCount;


?>