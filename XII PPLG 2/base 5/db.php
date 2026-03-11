<?php

$db = mysqli_connect(
    "localhost",
    "root", //Username
    "root", //password
    "xii_pplg2" //db name
);

if($db->connect_erno == 0){
    return "Database Terkoneksi";
}else{
    return "Database tidak Terkoneksi";
}
?>