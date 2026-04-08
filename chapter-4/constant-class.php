<?php 

    class Time{

        public const DAY_IN_SEC = 60 * 60 * 20;
    
        public function tomorrow(){
            return time() + Time::DAY_IN_SEC;
        }
    }


    echo Time::DAY_IN_SEC . "<br>";

    $clock = new  Time;
    echo $clock->tomorrow();



?>