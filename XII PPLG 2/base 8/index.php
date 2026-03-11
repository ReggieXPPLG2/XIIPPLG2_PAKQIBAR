<?php

$umur = 17;
if (angka2() >= 17){
    echo "Dapat KTP";
}else{
    echo "Ga Dapet KTP";
}
angka3("too cool");

function angka1(){
    echo 17; //echo berfungsi untuk menampilkan
}
function angka2(){
    return 17; // return = mejadikan fungsi bernilai
}
function angka3($data){
    echo "<br>";
    echo "data ku = ", $data;
}
?>