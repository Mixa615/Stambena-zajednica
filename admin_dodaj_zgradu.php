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
 $maticni_broj = $_POST['maticni_broj'];
 $PIB = $_POST['PIB'];
 $tekuci_racun_sz = $_POST['tekuci_racun_sz'];
 $city = $_POST['city'];
 $street = $_POST['street'];
 $number = $_POST['number'];
 $br_stanara = $_POST['br_stanara'];
 $id_upravnika = $_POST['id_upravnika'];
 $lift = isset($_POST['lift']) ? $_POST['lift'] : 0;
 
 
 $sql_query = "INSERT INTO `Zgrade` (`Maticni_broj`, `PIB`, `Tekuci_racun_sz`, `Grad`, `Ulica`, `Broj`, `Broj_stanara`, `Lift`, `id_upravnika`) 
 VALUES ('$maticni_broj','$PIB','$tekuci_racun_sz','$city','$street', '$number', '$br_stanara', '$lift', '$id_upravnika')";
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
                            <td align="center"><label>Dodavanje zgrade</label></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="maticni_broj" placeholder="Maticni broj" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="PIB" placeholder="PIB" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="Tekuci_racun_sz" placeholder="Tekuci racun stambene zajednice" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="city" placeholder="Grad" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="street" placeholder="Ulica" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="number" placeholder="Broj" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="br_stanara" placeholder="Broj stanara" required /></td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Lift</label>
                                <input type="checkbox" name="lift" id="admin" value=1>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="text" name="id_upravnika" placeholder="ID upravnika" required /></td>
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