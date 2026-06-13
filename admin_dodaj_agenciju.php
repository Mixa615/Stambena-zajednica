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
 $first_name = $_POST['first_name'];
 $last_name = $_POST['last_name'];
 $jmbg = $_POST['jmbg'];
 $phone_num = $_POST['phone_num'];
 $mejl = $_POST['mejl'];
 $id_agencije = $_POST['id_agencije'];
 
 
 $sql_query = "INSERT INTO `Upravnici` (`Ime`, `Prezime`, `JMBG`, `Broj_telefona`, `Mejl`, `id_agencije`) 
 VALUES  ('$first_name','$last_name','$jmbg','$phone_num','$mejl', '$id_agencije')";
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
                            <td align="center"><label>Dodavanje upravnika</label></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="name" placeholder="Naziv" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="phone_num" placeholder="Broj telefona" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="city" placeholder="Grad" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="street" placeholder="Ulica" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="number" placeholder="Mroj" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="maticni_broj" placeholder="Maticni broj" required /></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="pib" placeholder="PIB" required /></td>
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