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

if(isset($_GET['id_zgrade']))
{
$id_zgrade = $_GET['id_zgrade'];
 $sql_query="SELECT * FROM Zgrade WHERE id_zgrade=".$_GET['id_zgrade'];
 $result_set=mysqli_query($con,$sql_query);
 $fetched_row=mysqli_fetch_row($result_set);
}

if(isset($_POST['btn-save'])){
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
 
 
 // sql query for inserting data into database
 $sql_query = "UPDATE `Zgrade` 
 SET Maticni_broj = '$maticni_broj', PIB = '$PIB', Tekuci_racun_sz = '$tekuci_racun_sz', Grad = '$city', Ulica = '$street', Broj = '$number'
 Broj_stanara = '$br_stanara', Lift = '$lift', id_upravnika = '$id_upravnika' WHERE id_zgrade = '$id_zgrade'";
 // sql query for inserting data into database
 // sql query execution function
 if(mysqli_query($con,$sql_query))
 {
  ?>
  <script type="text/javascript">
    alert('Podatak je sacuvan');
    window.location.href="admin_zgrade.php?id=<?php echo $_SESSION['id'];?>";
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
                <label id="back_btn"><a href="admin_zgrade.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                <form method="post" id="add_form">
                    <table align="center">
                        <tr>
                            <td align="center"><label>Izmeni zgradu</label></td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Maticni broj</label>
                                <input type="text" name="maticni_broj" value="<?php echo $fetched_row[1]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">PIB</label>
                                <input type="text" name="PIB" value="<?php echo $fetched_row[2]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Tekuci racun stambene zajednice</label>
                                <input type="text" name="tekuci_racun_sz" value="<?php echo $fetched_row[3]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Grad</label>
                                <input type="text" name="city" value="<?php echo $fetched_row[4]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Ulica</label>
                                <input type="text" name="street" value="<?php echo $fetched_row[5]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                            <label for="stanar" class="tip_text">Broj ulice</label>
                                <input type="text" name="number" value="<?php echo $fetched_row[6]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Broj stanara</label>
                                <input type="text" name="br_stanara" value="<?php echo $fetched_row[7]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <?php
                                if ($fetched_row[8] == 1) {
                                    echo "Da";
                                    $isChecked = "checked"; 
                                } else {
                                    echo "Ne";
                                    $isChecked = "";
                                }
                                ?>
                                <label for="stanar" class="tip_text">Lift</label>
                                <input type="checkbox" name="lift" id="admin" value="1" <?php echo $isChecked; ?>>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Id upravnika</label>
                                <input type="text" name="id_upravnika" value="<?php echo $fetched_row[9]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td><button type="submit" name="btn-save"><strong>Sacuvaj</strong></button></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </center>
</body>
</html>