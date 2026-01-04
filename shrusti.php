<?php
session_start();

if($_POST){
        if($_POST["btn"]=="YES"){
           if(!isset($_SESSION['yes'])){
            $_SESSION['yes']=true;
            $_SESSION['no']=null;
           }
            header("Refresh:0");
        }else if($_POST["btn"]=="NO"){
            if(!isset($_SESSION['no'])){
            $_SESSION['no']=true;
            $_SESSION['yes']=null;
           }
            header("Refresh:0");
            
        }else{
            $_SESSION['yes']=null;
            $_SESSION['no']=null;
            header("Refresh:0");
        }
        
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>

    <style>
        body h1{
            display:flex;
            flex-direction:column;
            justify-self:center;
            white-space:normal;
            overflow-wrap:break-word;
            word-wrap:break-word; 
        }
        .main{
            margin-top:20px;
            width:90%;
            display:flex;
            justify-content: center;
            justify-self: center;
            align-items:center;
            background-color:lightpink;
            color:red;
            flex-direction:column;
            padding:5px;

        }
        .main1{
            display:flex;
            justify-content: space-between;
            justify-self:center;
            padding: 10px;
            align-items:center;
            background-color:lightpink;
            color:red;
            width: 90%;
            height:20px;
            gap:20;

        }

        .btn{
            background-color:pink;
            border:2px solid white;
            padding:4px;
            border-radius:5px;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            box-shadow:6px 5px 20px black;
        }
    </style>
</head>
<body>
<h2 style="color:white; background-color:lightcoral; text-shadow:7px 5px 20px red; border-radius:4px; padding:5px;">For mahh favourite girl!</h2>
<h1>
    <p>I want to tell you something...</p>
    <p> could i tell you ?</p>
</h1>
<div class="main1">

    <form action="shrusti.php" method="post">
        <input type="submit" value="YES" name="btn" class="btn">
    </form>
    <form action="shrusti.php" method="post">
        <input type="submit" value="NO" name="btn" class="btn">
    </form>
    <?php
    if($_SESSION['yes'] || $_SESSION['no']){
   
    echo  '<form action="shrusti.php" method="post">
        <input type="submit" value="Clear" name="btn" class="btn">
        </form>';
    }
        ?>
</div>

<div class="main" style=" border-radius:5px;">
    <?php 
    if($_SESSION){
        if($_SESSION['yes']==true){
            echo "<h1>I love you so much...</h1>";
        }
        if($_SESSION['no']==true){
            echo "<h3>To bi kais vandri tu no kais etle nai bolu em ? htttttttt</h3>";
            echo "<h1>I love you so much...</h1>";
        }
    }
     ?>
</div>
<p style="justify-self:center; color:white; background-color:blue; padding:4px; border-radius:5px; text-shadow:2px 2px 20px red;">From Yours Monkey!</p>

    
</body>
</html>

