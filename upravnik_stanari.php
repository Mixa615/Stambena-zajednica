<?php
session_start();

if($_SESSION['type'] !== "Upravnik"){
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
        function detail(id, id_zgrade, id_stana)
        {
            <?php
            
            ?>
            window.location.href='upravnik_stanovi.php?id='+id+'&id_zgrade='+id_zgrade+'&id_stana='+id_stana;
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
                <label id="back_btn"><a href="upravnik_home.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                    <?php
                    
                    $id = $_SESSION['id'];
                    $id_zgrade = $_GET['id_zgrade'];
                    $upit = "SELECT Stanari.*, Zgrade.id_zgrade FROM Stanovi 
                    JOIN Zgrade ON Stanovi.id_zgrade = Zgrade.id_zgrade 
                    JOIN Stanari ON Stanari.id_stana = Stanovi.id_stana
                    WHERE Stanovi.id_zgrade = $id_zgrade";
                    $rezultat = mysqli_query($con, $upit);
    
                    ?>
                <table align="center">
                <tr>
                    <th colspan="6">Stanari</th>
                </tr>
                <tr>
                    <th>Redni broj</th>
                    <th>Ime</th>
                    <th>Prezime</th>
                    <th>Broj telefona</th>
                    <th>Mejl</th>
                    <th>Stan</th>
                </tr> 
                    <?php 
                    $br = 1;
                    while($row = mysqli_fetch_row($rezultat)){
                        ?>
                        <tr>
                            <td><?php echo $br."."; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[4]; ?></td>
                            <td><?php echo $row[5]; ?></td>
                            <td align="center"><a href="javascript:detail(<?php echo $id; ?>, <?php echo $row[8]; ?>, <?php echo $row[6]; ?>)"><img src="pictures/stan.png" alt="Details" id="list_img"></a></td>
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