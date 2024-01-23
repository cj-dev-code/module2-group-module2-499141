<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css" type="text/css">
<title>Calculator</title>

<body>

<form action="http://ec2-54-208-38-36.compute-1.amazonaws.com/~joseph/calculator.php" method="GET">
<p>Please select your operation:</p>
<input type="radio" id="mult" name="op" value="*">
<label for="mult">Multiply</label><br>

<input type="radio" id="div" name="op" value="d">
<label for="div">Divide</label><br>

<input type="radio" id="add" name="op" value="a">
<label for="add">Add</label><br>

<input type="radio" id="sub" name="op" value="-">
<label for="sub">Subtract</label><br>

<label>Input X: </label>
<input type="number" step="any" name="x" ><br>

<label>Input Y: </label>
<input type="number" step="any" name="y" ><br>

<input type="submit" value="Submit">
</form>
</body>


</html>

<?php

function add($x, $y){
        return $x + $y;
}

$x = 3;
$y = 5;

function subtract($x, $y){
        return $x - $y;
}

function multiply($x, $y){
        return $x*$y;
}
function divide($x, $y){
    if ($y == 0){return "Error";}
    else return $x/$y;
}
?>


<?php

if ($_GET['op'] and $_GET['x']!=Null and $_GET['y']!=Null){
    if ($_GET['op']=="*"){
            echo "The answer is: ".(multiply($_GET['x'], $_GET['y']));
    }
    elseif ($_GET['op']=="d" and ($_GET['y']!=0)){
            echo "The answer is: ".(divide($_GET['x'], $_GET['y']));
    }

    elseif ($_GET['op']=="d" and ($_GET['y']==0)){
            echo "The answer is: Undefined.";
    }

    elseif ($_GET['op']=="a"){
        echo "The answer is: ".(add($_GET['x'], $_GET['y']));
    }
    elseif ($_GET['op']=="-"){
            echo "The answer is: ".(subtract($_GET['x'], $_GET['y']));
    }


}
?>
