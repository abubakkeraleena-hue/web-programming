<?php 
$num=1234;
$reverse=0;

while($num>0){
	$rem=$num%10;
	$revers=($reverse*10)+$rem;
	$num=(int)($num/10);
}

echo"revers number=".$reverse;
?>
