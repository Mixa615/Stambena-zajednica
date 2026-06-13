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
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">
        function edit(id, id_zgrade)
        {
            window.location.href='admin_menjaj_zgradu.php?id='+id+'&id_zgrade='+id_zgrade;
        }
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
                    <?php
                    
                    $id = $_SESSION['id'];
                    $upit = "SELECT * FROM Zgrade";
                    $rezultat = mysqli_query($con, $upit);
    
                    ?>
                <table align="center">
                <tr>
                    <th colspan="11">Sve zgrade</th>
                </tr>
                <tr>
                    <th>Redni broj</th>
                    <th>Maticni broj</th>
                    <th>PIB</th>
                    <th>Tekuci racun</th>
                    <th>Grad</th>
                    <th>Ulica</th>
                    <th>Broj</th>
                    <th>Broj stanara</th>
                    <th>Lift</th>
                    <th>Id upravnika</th>
                    <th>Izmeni</th>
                </tr> 
                    <?php 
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
                            <td><?php
                                if($row[8] == 1){
                                    echo "Da";
                                }
                                else{
                                    echo "Ne";
                                }
                                ?>
                            </td>
                            <td><?php echo $row[9]; ?></td>
                            <td align="center"><a href="javascript:edit(<?php echo $id; ?>, <?php echo $row[0]; ?>)"><img src="pictures/edit.png" alt="Details" id="list_img"></a></td>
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