<?php 

    class Student {

    }

    $classes = get_declared_classes();

    echo "Classes: " . implode(', ' , $classes) . "<br>";

    $classesNames = ["Product", "Student", "student"];

    foreach ($classesNames as $classesName) {
        if(class_exists($classesName)){
            echo "{$classesName} class ada. <br>";
        }else {
            echo "{$classesName} class tidak ada. <br>";
            
        }
    }

    // var_dump($something);
?>