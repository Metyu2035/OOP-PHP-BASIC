<?php 

    class Programmer {


    public static function makaSystem()
    {
        echo "Start Coding";
    }

    }

    class AmateurProgrammer extends Programmer {

        public static function makaSystem(){
            echo "Read documentation <br>";
            parent::makaSystem() . "<br>";
            echo "Clean up mess. <br>";
        }
    }

    echo "Programmer: <br>";
    echo Programmer::makaSystem() . "<br>";

    echo "Amature Programmer: <br>";
    echo AmateurProgrammer::makaSystem() . "<br>";





?>