<?php declare(strict_types = 1);
namespace App;
class Author 
{
    public string $name;
    public function __construct($name, public int $age)
    {
        $this->name = $name;
        var_dump('Author class Instantiated');
        echo $name;
    } 

    // Promoted properties in php shorthand
    // we can remove the class property in the 
    // argument defination in the constructor 
    // public is default rest are the private and the protected
    // after public add static to create it static keyword 
    // call static functions using the scope resolution operator :: 
    // use namespace 
}