<?php
session_start();

if($_SESSION['type'] !== "Upravnik"){
    header("Location: login.php");
    echo $_SESSION['type'];
}
include_once 'dbconfig.php';

$con=mysqli_connect("$host","$username","$password","maturski rad");

if($con==true){
     echo "Uspesno postavljanja konekcija ka bazi";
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
            if(confirm('Sigurni ste da zelite promenu podataka ?'))
            {
                window.location.href='edit.php?edit_id='+id;
            }
        }
        function stanari(id, id_zgrade)
        {
            if(confirm('Zelite videti stanare zgrade ?'))
            {
                window.location.href='upravnik_stanari.php?id='+id+'&id_zgrade='+id_zgrade;
            }
        }
    </script>
</head>
<body>
    <center>
    <div id="header">
        <div id="content">
            <label>Stambene zgrade</label>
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
                $mail = $_SESSION['mail'];
                $query = mysqli_query($con, "SELECT * FROM Upravnici AS u WHERE u.id_upravnika = $id");
                while($result = mysqli_fetch_assoc($query)){
                    $res_Firstname = $result['Ime'];
                    $res_Lastname = $result['Prezime'];
                    $res_Mail = $result['Mejl'];
                    $res_Type = $_SESSION['type'];
                }
                ?>
                <div id="picture">
                    <img src="pictures/person-icon-1682.png" alt="Upravnik" width="150" height="auto">
                </div>
                <div id="name">
                    <header ><?php echo $res_Firstname." ".$res_Lastname ?></header>
                    <label id="Mejl"><?php echo $res_Mail; ?></label>
                    <label id="Ime"><?php echo $res_Type; ?></label>
                </div>
            </div>
            <table align="center">
            <tr>
                <th colspan="9">Zgrade</th>
            </tr>
            </tr>
                <th rowspan="2">Redni broj</th>
                <th rowspan="2">Maticni broj</th>
                <th rowspan="2">PIB</th>
                <th rowspan="2">Tekuci racun stambene zajednice</th>
                <th colspan="3">Adresa</th>
                <th rowspan="2">Broj stanara</th>
                <th rowspan="2">Stanari</th>
            </tr>
            <tr>
                <th>Grad</th>
                <th>Ulica</th>
                <th>Broj ulice</th>
            </tr>
            <?php 
            $upit = "SELECT * FROM `Zgrade` WHERE id_upravnika = $id";
            $rezultat = mysqli_query($con, $upit);
            $br = 1;
            while($row = mysqli_fetch_row($rezultat)){

                ?>
                <tr>
                    <td><?php echo $br."."; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
                    <td><?php echo $row[3]; ?></td>
                    <td><?php echo $row[4]; ?></td>
                    <td><?php echo $row[5]; ?></td>
                    <td><?php echo $row[6]; ?></td>
                    <td><?php echo $row[7]; ?></td>
                    <td align="center"><a href="javascript:stanari(<?php echo $id; ?>, <?php echo $row[0]; ?>)"><img src="pictures/stanovi.png" alt="Stanari" id="list_img"></a></td>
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