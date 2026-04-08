<?php 

    class Student {

    }

    //cara membuat instance dalam class yang bisa dipakai berkali-kali.
    $person1 =  new Student;
    $person2 = new Studnent;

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