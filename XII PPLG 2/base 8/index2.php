<?php
    // Super Global Variable
    function cek_data($data){
        if(isset($_GET[$data]) == true){
            return $_GET[$data];
        }else{
        return "nodata";
    }
}

    $kkm= 78;
    if (cek_data('nilai') != "nodata") {
    if (cek_data('nilai') >= $kkm) {
        echo "<h1>LULUS</h1>";
    } else {
        echo "<h1>TIDAK LULUS</h1>";
    }
}
?>



<html>
    <head>
        <title>Cek Nilai USK</title>
    </head>
    <body>
        <h1><?php echo cek_data('nama'); ?></h1>
        <h1><?php echo cek_data('nilai'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Nama</lable>
            <input type="text" name="nama">
            <br>
            <label>Nilai</label>
            <input type="number" name="nilai">
            <br>
            <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html>

<!-- buat kkm -->

