<?php
class student 
{
    public $name;
    public $roll;
    function display()
    {
        echo"student details";

    }
}
$obj = new student ();
echo get_class($obj);
?>