<?php
$a=array("fathima"=>20,"zainab"=>30,"eva"=>35,"sheza"=>10);
echo "<h1>Array before sorting</h2><br>";
print_r($a);
echo"<br>";
asort($a);
echo "<br><h1> Array after ascending order </h1><br>";
print_r($a);
echo "<br>";
ksort($a);
echo "<br><h1> Array after descending order </h1><br>";
print_r($a);
