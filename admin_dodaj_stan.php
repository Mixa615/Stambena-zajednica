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

if(isset($_POST['btn-save']))
{
 // promenljive za unos podataka
 $redovni_broj = $_POST['redovni_broj'];
 $kvadratura = $_POST['kvadratura'];
 $broj_clanova = $_POST['broj_clanova'];
 $id_zgrade = $_POST['id_zgrade'];
 
 
 $sql_query = "INSERT INTO `Stanovi` (`Redni_broj`, `Kvadratura`, `Broj_clanova`, `id_zgrade`) 
 VALUES ('$redovni_broj','$kvadratura','$broj_clanova','$id_zgrade')";
 if(mysqli_query($con,$sql_query))
 {
  ?>
  <script type="text/javascript">
    alert('Podatak je sacuvan');
    window.location.href="admin_home.php?id=<?php echo $_SESSION['id'];?>";
  </script>
  <?php
 }
 else
 {
  ?>
  <script type="text/javascript">
    alert('Greska! Podatak nije dodat! ');
  </script>
  <?php
 }
 // sql query execution function
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">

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
                <label id="back_btn"><a href="admin_home.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                <form method="post" id="add_form">
                    <table align="center">
                        <tr>
                            <td align="center"><label>Dodavanje stana</label></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="redovni_broj" placeholder="Redovni broj" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="kvadratura" placeholder="Kvadratura" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="broj_clanova" placeholder="Broj clanova" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="id_zgrade" placeholder="Id zgrade" required /></td>
                        </tr>
                        <tr>
                            <td><button type="submit" name="btn-save"><strong>Dodaj</strong></button></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </center>
</body>
</html>