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
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">
        function detail(id, id_racuna)
        {
            <?php
            
            ?>
            window.location.href='stanar_upit_racun.php?id='+id+'&id_racuna='+id_racuna;
        }
    </script>
    <title>Document</title>
</head>
<body>
    <center>
        <div id="header">
            <div id="content">
                <label>Stambena zajednica</label>
            </div>
            <div class="edit">
                <label id="back_btn"><a href="stanar_home.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                    <?php
                    
                    $id = $_SESSION['id'];

                    $upit = "SELECT Zgrade.* FROM Stanovi JOIN Zgrade ON Stanovi.id_zgrade = Zgrade.id_zgrade WHERE Stanovi.id_stana = $id";
                    $rezultat = mysqli_query($con, $upit);
                    $row = mysqli_fetch_row($rezultat);
    
                    ?>
                <table align="center">
                <tr>
                    <th colspan="6">Racuni</th>
                </tr>
                <tr>
                    <th>Redni broj</th>
                    <th>Datum izdavanja</th>
                    <th>Datum prometa</th>
                    <th>Obracunski predio</th>
                    <th>Rok placanja</th>
                    <th>Detalji racuna</th>
                </tr> 
                    <?php 
                    $upit = "SELECT * FROM `Racuni` as r WHERE r.id_stana = $id";
                    $rezultat = mysqli_query($con, $upit);
                    $br = 1;
                    while($row = mysqli_fetch_row($rezultat)){
                        ?>
                        <tr>
                            <td><?php echo $br."."; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[3]." - ".$row[4]; ?></td>
                            <td><?php echo $row[6]; ?></td>
                            <td align="center"><a href="javascript:detail(<?php echo $id; ?>, <?php echo $row[0]; ?>)"><img src="pictures/list.png" alt="Details" id="list_img"></a></td>
                        </tr>
                        <?php
                        $br = $br + 1;
                    }
                    ?>
                </table>
            </div>
        </div>
    </center>
</body>
</html>