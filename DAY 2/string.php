<?php
    $string = "Tejas";
    echo strtoupper($string)."<br>";
    echo strtolower($string)."<br>";
    echo strlen($string)."<br>";
    echo substr($string,1,3)."<br>";
    $new = str_replace("Tejas","Jadav",$string);
    echo $new;
?>
