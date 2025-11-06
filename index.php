
<?php
session_start();

$num = isset($_POST['input']) ? $_POST['input'] : "";

// عند الضغط على الأزرار
if(isset($_POST['num'])){
    if($_POST['num']=="c"){
        $num = "";
    } else {
        $num .= $_POST['num'];
    }
}

// عند الضغط على العمليات
if(isset($_POST['op'])){
    $num .= $_POST['op'];
}
// عند Backspace
if(isset($_POST['btn']) && $_POST['btn'] == "⌫"){
    $num = substr($num, 0, -1); // حذف آخر حرف
}

// عند الضغط على =
if(isset($_POST['equal'])){
    $numEval = str_replace(['x','÷'], ['*','/'], $num); // تحويل العمليات
    $result = safeCalculate($numEval);
    $num = $result; // نعرض العملية والناتج في نفس الخانة
}

// دالة تقييم التعبير بأمان
function safeCalculate($expression){
    try {
        // منع القسمة على صفر
        if(strpos($expression,'/0') !== false){
            return "Cannot divide by zero!";
        }
        // تقييم التعبير
        $res = eval("return $expression;");
        return $res;
    } catch(Throwable $e){
        return "Error!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calc">
    <form action="" method="post">
<input type="text" class="maininput" name="input" value="<?php echo $num; ?>"readonly>
        
        <br>

        <!-- أزرار الأرقام والعمليات -->
         <div class="btns">

        <input type="submit" class="c" name="num" value="c">
        <input type="submit" class="numbtn" name="num" value="(">
        <input type="submit" class="numbtn" name="num" value=")"> 
        <button type="submit" name="btn" value="⌫" class="backspace">⌫</button><br>

        

        <input type="submit" class="numbtn" name="num" value="7">
        <input type="submit" class="numbtn" name="num" value="8">
        <input type="submit" class="numbtn" name="num" value="9">
        <input type="submit" class="calbtn" name="op" value="-"><br>

        <input type="submit" class="numbtn" name="num" value="4">
        <input type="submit" class="numbtn" name="num" value="5">
        <input type="submit" class="numbtn" name="num" value="6">
        <input type="submit" class="calbtn" name="op" value="x"><br>

        <input type="submit" class="numbtn" name="num" value="1">
        <input type="submit" class="numbtn" name="num" value="2">
        <input type="submit" class="numbtn" name="num" value="3">
        <input type="submit" class="calbtn" name="op" value="÷"><br>
        
        <input type="submit" class="numbtn" name="num" value=".">
        <input type="submit" class="numbtn" name="num" value="0">
        <button type="submit" class="calbtn" name="op" value="-">-/+</button>
        <input type="submit" class="calbtn" name="op" value="+">
         <br>
                <input type="submit" class="equal" name="equal" value="=">

    </form>
</div>
</div>

</body>
</html>
