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
        function edt_id(id)
        {
            if(confirm('Sigurni ste da zelite promenu podataka?'))
            {
                window.location.href='edit.php?edit_id='+id;
            }
        }
    </script>
</head>
<body>
    <center>
    <div id="header">
        <div id="content">
            <label>Stambena zajednica</label>
        </div>
        <div class="logout">
            <label id="logout_btn"><a href="logout.php" id="a_logout">Log Out</a></label>
        </div>
        <div class="edit">
            <label id="edit_btn"><a href="javascript:edt_id('<?php echo $_SESSION['id'];?>')" id="a_edit">Edit Account</a></label>
        </div>
    </div>
    <div id="body">
        <div id="content">
            <div id="personal">
                <?php
                $id = $_SESSION['id'];
                $query = mysqli_query($con, "SELECT s.* FROM Stanari AS s WHERE id_stanara = $id");
                $result = mysqli_fetch_assoc($query);
                $res_Firstname = $result['Ime'];
                $res_Lastname = $result['Prezime'];
                $res_Mail = $result['Mejl'];
                $res_Type = $_SESSION['type'];
                $_SESSION['firstname'] = $result['Ime'];
                $_SESSION['lastname'] = $result['Prezime'];
                $_SESSION['mail'] = $result['Mejl'];

                $query_upravnik = mysqli_query($con, "SELECT Upravnici.* 
                FROM Stanari 
                JOIN Stanovi ON Stanari.id_stana = Stanovi.id_stana
                JOIN Zgrade ON Stanovi.id_zgrade = Zgrade.id_zgrade 
                JOIN Upravnici ON Upravnici.id_upravnika = Zgrade.id_upravnika 
                WHERE Stanari.id_stanara = $id");

                $result_upravnik = mysqli_fetch_row($query_upravnik);
                if($result_upravnik){
                    $upravnik_Firstname = $result_upravnik[1];
                    $upravnik_Lastname = $result_upravnik[2];
                    $upravnik_Mail = $result_upravnik[5];
                    $upravnik_Number = $result_upravnik[4];
                }

                $upit = "SELECT Zgrade.* 
                FROM Stanovi 
                JOIN Zgrade ON Stanovi.id_zgrade = Zgrade.id_zgrade
                JOIN Stanari ON Stanovi.id_stana = Stanari.id_stana
                WHERE Stanari.id_stanara =$id";
                $rezultat = mysqli_query($con, $upit);
                $row = mysqli_fetch_row($rezultat);

                ?>
                <div id="picture">
                    <img src="pictures/person-icon-1682.png" alt="Upravnik" width="150" height="auto">
                </div>
                <div id="name">
                    <header><?php echo $res_Firstname." ".$res_Lastname ?></header>
                    <label id="tip"><?php echo $res_Type ?></label>
                    <label for="" id="mejl">Mejl: <?php echo $res_Mail;?></label>
                    <label id="adresa"><?php echo "Adresa: ".$row[4]." ".$row[5]." ".$row[6]; ?></label>
                </div>
            </div>
        </div>
        <div id="btns">
            <button type="submit" class="stanari_btn" onclick="window.location.href='stanar_racuni.php'">Prosli racuni</button>
            <button type="button" class="stanari_btn" onclick="window.location.href='stanar_stanari.php'">Stanari zgrade</button>
        </div>
        <div id="upravnikInfo">
            <div id="name">
                <header id="upravnik">Upravnik zgrade: <?php echo $upravnik_Firstname." ".$upravnik_Lastname; ?></header>
                <label id="broj_telefona"><?php echo "Broj telefona: ".$upravnik_Number; ?></label>
                <label id="tekuci_racun"><?php echo "Tekuci racun stambene zajednice: ".$upravnik_Number; ?></label>
            </div>
            <div id="picture">
                <img src="pictures/person-icon-1682.png" alt="Upravnik" width="150" height="auto">
            </div>
        </div>
    </div>
    </center>
</body>
</html>