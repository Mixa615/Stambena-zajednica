<?php
session_start();

if($_SESSION['type'] !== "Admin"){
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
            if(confirm('Sigurni ste da zelite promenu podataka ?'))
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
                $query = mysqli_query($con, "SELECT a.* FROM Admini AS a WHERE id_admina = $id");
                $result = mysqli_fetch_assoc($query);
                $res_Firstname = $result['Ime'];
                $res_Lastname = $result['Prezime'];
                $res_Mail = $result['Mejl'];
                $res_Type = $_SESSION['type'];
                $_SESSION['firstname'] = $result['Ime'];
                $_SESSION['lastname'] = $result['Prezime'];
                $_SESSION['mail'] = $result['Mejl'];

                ?>
                <div id="picture">
                    <img src="pictures/person-icon-1682.png" alt="Upravnik" width="150" height="auto">
                </div>
                <div id="name">
                    <header><?php echo $res_Firstname." ".$res_Lastname ?></header>
                    <label id="tip"><?php echo $res_Type ?></label>
                    <label for="" id="mejl">Mejl: <?php echo $res_Mail;?></label>
                </div>
            </div>
        </div>
        <div id="btns_admin">
            <div id="add_btns">
                <header class = "btns_title">Dodavanje novih podataka</header>
                <button type="submit" class="admini_btn" onclick="window.location.href='admin_dodaj_zgradu.php?id=<?php echo $_SESSION['id']; ?>'">Dodaj zgradu</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_dodaj_stan.php?id=<?php echo $_SESSION['id']; ?>'">Dodaj stan</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_dodaj_stanara.php?id=<?php echo $_SESSION['id']; ?>'">Dodaj stanara</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_dodaj_upravnika.php?id=<?php echo $_SESSION['id']; ?>'">Dodaj upravnika</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_dodaj_agenciju.php?id=<?php echo $_SESSION['id']; ?>'">Dodaj agenciju</button>
            </div>
            <div id="edit_btns">
                <header class = "btns_title">Menjanje postojecih podataka</header>
                <button type="submit" class="admini_btn" onclick="window.location.href='admin_zgrade.php?id=<?php echo $_SESSION['id']; ?>'">Menjaj zgradu</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_stanovi.php?id=<?php echo $_SESSION['id']; ?>'">Menjaj stan</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_stanari.php?id=<?php echo $_SESSION['id']; ?>'">Menjaj stanara</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_upravnici.php?id=<?php echo $_SESSION['id']; ?>'">Menjaj upravnika</button>
                <button type="button" class="admini_btn" onclick="window.location.href='admin_agencije.php?id=<?php echo $_SESSION['id']; ?>'">Menjaj agenciju</button>
            </div>
        </div>
    </div>
    </center>
</body>
</html>