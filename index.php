<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    
    .alldiv{
        margin-top: 40px;
        background-color: whitesmoke;
        height: 9cm;
        width: 14cm;
        border-radius: 10px;
       box-shadow: 5px 10px 18px #0c4250ff;

    }
.num{
    font-size: 18px;
    border-radius: 7px;
    padding: 10px;
}
.num:focus{
    box-shadow: 5px 10px 18px #888888;
    transition: 0.5s;
    border: 2px solid #ec0404ff;
    background: transparent;
}
label{
    font-size: 18px;
}
.button{
    font-size: 20px;
    border-radius: 7px;
    background-color: #6f4af7ff;
    box-shadow: 2px 4px 6px #250450ff;
    cursor: pointer;
    margin: 1px;
     margin-top: -18px;

}
.button:hover{
    background-color: #9b59b6ff;
    color: black;
    box-shadow: 5px 10px 18px #888888;
    cursor: pointer;
    transition: 0.5s;
    background-color: #076125ff;
    border: 2px solid #ec0404ff;;
}
.reset{
    font-size: 20px;
    border-radius: 7px;
    background-color: red;
    box-shadow: 7px 7px 7px #11a4c9ff;
    cursor: pointer;
    margin: 10px;
    padding: 5px;
    width: 5cm;
}
.reset:hover{
    background-color: #f05454ff;
    color: black;
    box-shadow: 5px 10px 18px #888888;
    cursor: pointer;
    transition: 0.5s;
    background-color: #076125ff;
    border: 2px solid red;
}
.php{
    font-size: 30px;
    margin-top: 30px;
    font-weight: bold;
     width: 14cm;
    height: 1.5cm;
    border-radius: 10px;
    box-shadow: 7px 7px 7px  #6f4af7ff;
    background-color: #076125ff;
    padding: 10px;
    text-align: center;
    color: white;
    text-shadow: 2px 2px 4px #000000;
text-align: center;
}
h1{
    font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    color: black;
    text-shadow: 4px 4px 4px #20075cff;
    margin-top: 60px;
    width: 14cm;
    border-radius: 10px;
    box-shadow: 5px 10px 18px #0c4250ff;
    background-color: whitesmoke;
    padding: 10px;
     width: 14cm;
}
.copy{
    font-size: 20px;
    margin-top: 90px;
    color: white;
    font-weight: bolder;
    text-shadow: 1px 1px 1px #000000;
    height: 0.8cm;
    width: 14.5cm;
    border-radius: 5px;
    box-shadow: 5px 10px 18px #074866ff;
    background-color: black;
    padding: 0px;
    text-align: center;
}
.copy:hover{
    background-color:#9b59b6ff;
    color: black;
    box-shadow: 5px 10px 18px #888888;
    cursor: pointer;
    transition: 0.5s;
    background-color: #f8f8f8ff;
}
</style>
<body><center>
    <h1>SIMPLE CALCULATOR</h1>
    <div class="alldiv">
        <br><br><br><br>
        
        <form method="POST">
<label for="num1">FIRST NUMBER</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="number" name="num1" placeholder="enter the first number" class="num"> <br>
<br><br><br>
<label for="num2">SECOND NUMBER</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="number" name="num2" placeholder="enter the second number" class="num">  <br>
<br><br><br>
<input type="submit" name="add" value="ADD(+)" class="button">
<input type="submit" name="minus" value="MINUS(-)" class="button">
<input type="submit" name="times" value="TIMES(*)" class="button">
<input type="submit" name="divide" value="DIVIDE(/)" class="button"><br><br>
<input type="reset" name="reset" value="RESET" class="reset">
<div class="copy">copyrighted by ISHIMWE CLAUDE 2025-2026</div>
        </form>
    </div>
<div class="php">
    <?php
    if(isset($_POST['add']))
    {
        $box1=$_POST['num1'];
        $box2=$_POST['num2'];
        $both=$box1+$box2;
        echo $both;
    }
     if(isset($_POST['minus']))
    {
        $box1=$_POST['num1'];
        $box2=$_POST['num2'];
        $both=$box1-$box2;
        echo $both;
    }
     if(isset($_POST['times']))
    {
        $box1=$_POST['num1'];
        $box2=$_POST['num2'];
        $both=$box1*$box2;
        echo $both;
    }
     if(isset($_POST['divide']))
    {
        $box1=$_POST['num1'];
        $box2=$_POST['num2'];
        $both=$box1/$box2;
        echo $both;
    }
    ?>
    </div>
    </center>
</body>
</html>