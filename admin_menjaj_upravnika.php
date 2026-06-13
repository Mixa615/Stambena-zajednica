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

if(isset($_GET['id_upravnika']))
{
$id_upravnika = $_GET['id_upravnika'];
 $sql_query="SELECT * FROM Upravnici WHERE id_upravnika=".$_GET['id_upravnika'];
 $result_set=mysqli_query($con,$sql_query);
 $fetched_row=mysqli_fetch_row($result_set);
}

if(isset($_POST['btn-save'])){
 // promenljive za unos podataka
 $first_name = $_POST['first_name'];
 $last_name = $_POST['last_name'];
 $jmbg = $_POST['jmbg'];
 $phone_num = $_POST['phone_num'];
 $mejl = $_POST['mejl'];
 $id_agencije = $_POST['id_agencije'];
 
 
 // sql query for inserting data into database
 $sql_query = "UPDATE `Upravnici` 
 SET Ime = '$first_name', Prezime = '$last_name', JMBG = '$jmbg', Broj_telefona = '$phone_num', Mejl = '$mejl', id_agencije = '$id_agencije'
 WHERE id_upravnika = '$id_upravnika'";
 // sql query for inserting data into database
 // sql query execution function
 if(mysqli_query($con,$sql_query))
 {
  ?>
  <script type="text/javascript">
    alert('Podatak je sacuvan');
    window.location.href="admin_upravnici.php?id=<?php echo $_SESSION['id'];?>";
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
                <label id="back_btn"><a href="admin_upravnici.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                <form method="post" id="add_form">
                    <table align="center">
                        <tr>
                            <td align="center"><label>Izmeni upravnika</label></td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Ime</label>
                                <input type="text" name="first_name" value="<?php echo $fetched_row[1]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Prezime</label>
                                <input type="text" name="last_name" value="<?php echo $fetched_row[2]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">JMBG</label>
                                <input type="text" name="jmbg" value="<?php echo $fetched_row[3]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Broj telefona</label>
                                <input type="text" name="phone_num" value="<?php echo $fetched_row[4]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Mejl</label>
                                <input type="text" name="mejl" value="<?php echo $fetched_row[5]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                            <label for="stanar" class="tip_text">Id agencije</label>
                                <input type="text" name="id_agencije" value="<?php echo $fetched_row[6]; ?>" required />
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