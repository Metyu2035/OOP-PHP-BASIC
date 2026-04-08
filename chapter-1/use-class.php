<?php 

    class Student {

        var $fullName;
        var $lastName;

        var $country = "None";

        function sayHello(){
            return "Helo World";
        }

        function fullName(){
            return $this->fullName . '' . $this->lastName;
        }


    }

    //cara membuat instance dalam class yang bisa dipakai berkali-kali.
    $student1 =  new Student;

    $student1->firstName = "Metyu";
    $student1->lastName = "Ansek";
    
    

    echo $student1->firstName . "<br>";
    

    echo $student1->fullName() . "<br>";




?>