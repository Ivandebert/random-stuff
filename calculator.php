

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="calculator">
        <form method="post">
            <input type="number" step="any" name="number1" placeholder="Enter first number" required>
            <select name="syntax" required>
                <option value="">Please Select</option>
                <option value="plus">+</option>
                <option value="minus">-</option>
                <option value="multiple">x</option>
                <option value="divide">/</option>
            </select>
            <input type="number" name="number2" placeholder="Enter second number"required>
            <button type="submit">Calculate</button>
        </form>
    </div>
    <?php
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $num1=$_POST['number1'];
            $num2=$_POST['number2'];
            $method=$_POST['syntax'];
            $answer=0;
            $error=" ";

            if($method=="plus"){
                $answer=$num1+$num2;
                echo "$num1+$num2=$answer";
            }
            else if($method=="minus"){
                $answer=$num1-$num2;
                echo "$num1-$num2=$answer";
            }
            else if($method=="multiple"){
                $answer=$num1*$num2;
                echo "$num1*$num2=$answer";
            }
            else if($method=="divide"){
                if($num2==0){
                    $error="Division by zero is not allowed";
                    echo"<p style=\"color:red\">$error</p>";
                 }
                else {
                    $answer=$num1/$num2;
                    echo"$num1/$num2=$answer";
                }
            }
            
        }
        
    ?>
    
</body>
</html>