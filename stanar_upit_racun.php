<?php
session_start();

if($_SESSION['type'] !== "Stanar"){
    header("Location: login.php");
}
include_once 'dbconfig.php';

$con=mysqli_connect("$host","$username","$password","maturski rad");

if($con==true){
    // echo "Uspesno postavljanja konekcija ka bazi";
}
else{
    mysql_close($con);
    echo "Greska";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stambene zajednice</title>
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">

    </script>
</head>
<body>
    <center>
    <div id="header">
        <div id="content">
            <label>Stambena zajednica</label>
        </div>
        <div class="edit">
            <label id="back_btn"><a href="stanar_racuni.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
        </div>
    </div>
    <div id="body">
        <div id="content">
            <div id="Iznos">
                <?php
                
                $id = $_SESSION['id'];

                $id_racuna = $_GET['id_racuna'];

                $query_racun = mysqli_query($con, "SELECT * 
                FROM `Iznosi Racuna`
                WHERE id_racuna = $id_racuna;");

                $result_racun = mysqli_fetch_row($query_racun);
                if($result_racun){
                    $Zajednicka_struja = $result_racun[2];
                    $Lift = $result_racun[3];
                    $Ciscenje = $result_racun[4];
                    $Obrada_podataka = $result_racun[5];
                    $Upravnik = $result_racun[6];
                    $Odrzavanje_1 = $result_racun[7];
                    $Tekuci_fond = $result_racun[8];
                    $Investicioni_fond = $result_racun[9];
                    $Internet_za_video_nadzor = $result_racun[10];
                    $Tros_Tek_Racuna = $result_racun[11];
                    $Ukupan_za_obracunski_period = $result_racun[12];
                    $Prethodni_dug = $result_racun[13];
                    $Stari_dug = $result_racun[14];
                    $Ukupno_za_placanje = $result_racun[15];
                }

                $result_names = mysqli_query($con, "SHOW COLUMNS FROM `iznosi racuna`;");
                ?>
                <table align="center">
                <tr>
                    <th>Redni broj</th>
                    <th>Vrsta - Naziv usluga</th>
                    <th>Ukupna vrednost</th>
                </tr>
                <?php
                $rb = 0;
                while($row = mysqli_fetch_row($result_names))
                {
                    if($rb > 1){
                        ?>
                        <tr>
                            <th><?php echo $rb."."; ?></th>
                            <th><?php echo $row[0]; ?></th>
                            <th><?php echo $result_racun[$rb]; ?></th>
                        </tr>
                        <?php
                    }
                    $rb = $rb + 1;
                }
                ?>
                </table>
            </div>
        </div>
    </div>
    </center>
</body>
</html>