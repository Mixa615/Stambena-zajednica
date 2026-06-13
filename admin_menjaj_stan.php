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

if(isset($_GET['id_stana']))
{
$id_stana = $_GET['id_stana'];
 $sql_query="SELECT * FROM Stanovi WHERE id_stana=".$_GET['id_stana'];
 $result_set=mysqli_query($con,$sql_query);
 $fetched_row=mysqli_fetch_row($result_set);
}

if(isset($_POST['btn-save'])){
 // promenljive za unos podataka
 $redovni_broj = $_POST['redovni_broj'];
 $kvadratura = $_POST['kvadratura'];
 $broj_clanova = $_POST['broj_clanova'];
 $id_zgrade = $_POST['id_zgrade'];
 
 
 $sql_query = "UPDATE `Stanovi` 
 SET Redni_broj = '$redovni_broj', Kvadratura = '$kvadratura', Broj_clanova = '$broj_clanova', id_zgrade = '$id_zgrade' WHERE id_stana = '$id_stana'";
 if(mysqli_query($con,$sql_query))
 {
  ?>
  <script type="text/javascript">
    alert('Podatak je sacuvan');
    window.location.href="admin_stanovi.php?id=<?php echo $_SESSION['id'];?>";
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
                <label id="back_btn"><a href="admin_stanovi.php?id=<?php echo $_SESSION['id'];?>" id="a_back">Back</a></label>
            </div>
        </div>
        <div id="body">
            <div id="content">
                <form method="post" id="add_form">
                    <table align="center">
                        <tr>
                            <td align="center"><label>Izmeni stan</label></td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Redni broj</label>
                                <input type="text" name="redovni_broj" value="<?php echo $fetched_row[1]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Kvadratura</label>
                                <input type="text" name="kvadratura" value="<?php echo $fetched_row[2]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Broj clanova</label>
                                <input type="text" name="broj_clanova" value="<?php echo $fetched_row[3]; ?>" required />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="stanar" class="tip_text">Id zgrade</label>
                                <input type="text" name="id_zgrade" value="<?php echo $fetched_row[4]; ?>" required />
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