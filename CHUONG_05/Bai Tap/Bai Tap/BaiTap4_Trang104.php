<?php
$x = $_POST["So1"];
$y = $_POST["So2"];

if(isset($_POST["Cong"]))
{
    $kq = $x + $y;
    echo " $x + $y = $kq";
}

if(isset($_POST["Tru"]))
{
    $kq = $x - $y;
    echo " $x - $y = $kq";
}

if(isset($_POST["Nhan"]))
{
    $kq = $x * $y;
    echo " $x * $y = $kq";
}

if(isset($_POST["Chia"]))
{
    $kq = $x / $y;
    echo " $x / $y = $kq";
}

if(isset($_POST["Mod"]))
{
    $kg = $x % $y;
    echo "$x % $y = $kq";
}
?>