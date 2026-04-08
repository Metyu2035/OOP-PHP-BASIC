<?php 

    class Student {

        var $name;
        var $country = "None";

        function sayHello(){
            return "Helo World";
        }


    }

    //cara membuat instance dalam class yang bisa dipakai berkali-kali.
    $person1 =  new Student;
    $person2 = new Student;

    $person1->name = "Metyu";
    $person2->name = "Dimas";
    

    echo $person1->name . "<br>";
    echo $person2->name . "<br>";

    echo $person1->sayHello() . "<br>";
    echo $person2->sayHello() . "<br>";

    $class_methods = get_class_methods('Student');
    echo "Method milik student: ";
    echo "<prev>";
    print_r($class_methods);
    echo "</prev>";


    if(method_exists('Student', 'sayHello')){
        echo "Method sayHello tersedia";
    }else {
        echo "Method sayHello tidak tersedia";
    }

?>