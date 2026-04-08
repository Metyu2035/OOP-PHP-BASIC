<?php 

    class Student {

        var $name;
        var $country = "None";

    }

    //cara membuat instance dalam class yang bisa dipakai berkali-kali.
    $person1 =  new Student;
    $person2 = new Student;

    $person1->name = "Metyu";
    $person2->name = "Dimas";
    

    echo $person1->name . "<br>";
    echo $person2->name . "<br>";

    $class_vars = get_class_vars('Student');
    echo "Property milik student: ";
    echo "<prev>";
    print_r($class_vars);
    echo "</prev>";


    if(property_exists('Student', 'name')){
        echo "Property name tersedia";
    }else {
        echo "Property name tidak tersedia";
    }

?>