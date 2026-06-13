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

if(isset($_GET['id_agencije']))
{
$id_agencije = $_GET['id_agencije'];
 $sql_query="SELECT * FROM Upravnici WHERE id_agencije=".$_GET['id_agencije'];
 $result_set=mysqli_query($con,$sql_query);
 $fetched_row=mysqli_fetch_row($result_set);
}

if(isset($_POST['btn-save'])){
 // promenljive za unos podataka
 $name = $_POST['name'];
 $phone_num = $_POST['phone_num'];
 $city = $_POST['city'];
 $street = $_POST['street'];
 $number = $_POST['number'];
 $maticni_broj = $_POST['maticni_broj'];
 $PIB = $_POST['PIB'];
 
 
 $sql_query = "UPDATE `Agencije` 
 SET Naziv = '$name', Broj_telefona = '$phone_num', Grad = '$city', Ulica = '$street', Broj ='$number', Maticni broj = '$maticni_broj', PIB = '$PIB'
 WHERE id_agencije = '$id_agencije'";
 if(mysqli_query($con,$sql_query))
 {
  ?>
  <script type="text/javascript">
    alert('Podatak je sacuvan');
    window.location.href="admin_agencije.php?id=<?php echo $_SESSION['id'];?>";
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
                <label id="back_btn"><a href="admin_agencije.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                <form method="post" id="add_form">
                    <table align="center">
                        <tr>
                            <td align="center"><label>Izmeni agenciju</label></td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Naziv</label>
                                <input type="text" name="name" value="<?php echo $fetched_row[1]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Broj telefona</label>
                                <input type="text" name="phone_num" value="<?php echo $fetched_row[2]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Grad</label>
                                <input type="text" name="city" value="<?php echo $fetched_row[3]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Ulica</label>
                                <input type="text" name="street" value="<?php echo $fetched_row[4]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Broj</label>
                                <input type="text" name="number" value="<?php echo $fetched_row[5]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                            <label for="stanar" class="tip_text">Maticni broj</label>
                                <input type="text" name="maticni_broj" value="<?php echo $fetched_row[6]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                            <label for="stanar" class="tip_text"> PIB</label>
                                <input type="text" name="PIB" value="<?php echo $fetched_row[6]; ?>" required />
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