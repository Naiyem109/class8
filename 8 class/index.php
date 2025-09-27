<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class 8</title>
</head>
<!--Task 1 Start "Variable" -->

    <?php
    //local Variable
    function Naiyem(){
        $age= 20;
        echo"$age";
    }
    Naiyem();
    ?>

    <br>
    <br>

    <?php 
    //Global Variable
    $name= "Naiyem";
    function name(){
        global $name;
        echo"$name";
    }
    name();
    ?>

    <br>
    <br>
    
    <?php 
    //Static Variable
    function Oder_Count(){
       static $count=0;
        $count++;
        echo $count . "<br>";
    }
    Oder_Count();
    Oder_Count();
    Oder_Count();
    Oder_Count();
    Oder_Count();
    Oder_Count();
    ?>

    <br>
    <br>

<!--Task 1 End "Variable" -->

<!-- Task 2,3,4 Start "Data Types" "casting" "constants" -->

    <?php 
    $name= "Nazmul Hasan Naiyem";
    $age= 20;
    $price= 25.99;
    $userstats= true;
    $fruts= array("Apple", "Banana", "Orange");
    $address = null;

    var_dump($name);
    echo"<br>";
    var_dump($age);
    echo "<br>";
    var_dump($price);
    echo "<br>";
    var_dump($userstats);
    echo "<br>";
    var_dump($fruts);
    echo "<br>";
    var_dump($address);
    echo "<br>";
    echo "<br>";

    $age= (string) $age; //casting
    var_dump($age);
    echo "<br>";
    echo "<br>";

    define("NAME","My name is $name");
    echo NAME;
    echo"<br>";
    echo "<br>";

    ?>

 <!-- Task 2,3,4 End "Data Types" "casting" "constants" -->

<!-- tesk 5 Start Math Function -->

    <?php 
    echo abs(-20);
    echo "<br>";
    echo pow(5,5);
    echo "<br>";
    echo round(5.4);
    echo "<br>";
    echo round(5.8);
    echo "<br>";
    echo max(10,20,30,60);
    echo "<br>";
    echo min(600,1500,100,75);
    echo "<br>";
    echo "<br>";
    ?>

 <!-- tesk 5 End Math Function -->

<!-- Task 6 Start if statement -->

    <?php 
    $marks= 85;

    if ($marks>=80){
       echo "A+"; 
    }
    elseif ($marks>=65){
       echo "A"; 
    }
    elseif ($marks>=55){
        echo "B";
    }
    else {
       echo "F"; 
    }  

    echo "<br>";
    echo "<br>";
    ?>

<!-- Task 6 End if statement -->

<!-- Tesk 7 Start Switch -->
    <?php
    $favcolor = "red";

    switch ($favcolor) {
    case "red":
    echo "My favorite color is red.";
    break;
    case "blue":
    echo "My favorite color is blue.";
    break;
    case "green":
    echo "My favorite color is green.";
    break;
    default:
    echo "My favorite color is neither red, blue, nor green!";
    }
    ?>

<!-- Tesk 7 End Switch -->
    
</body>
</html>