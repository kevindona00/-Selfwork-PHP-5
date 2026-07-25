<?php

$numbers = [0,1,2,3,4,5,6,7,8,9,10];

$somma= 0;

$conteggio=0;


 foreach($numbers as $number){
    if($number%2==0){
$somma= $somma + $number;
$conteggio= $conteggio+1;
    }
 }

 $media= $somma/$conteggio;
 echo " la media dei numeri pari è:".$media;


?>