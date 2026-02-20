<?php

class Person() {
    protected $name;
    protected $age;

    function __construct(){
        $this->name = $name;
        $this->age = $ag;

    }

    function introduce(){
        return "Hi, I am $this->name and I am $this->age years old."
        }
}

$person = new Person("Gab", 23);
echo $person->introduce();
?>