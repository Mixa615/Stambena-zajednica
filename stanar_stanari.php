<?php
session_start();

if ($_SESSION['type'] !== "Stanar") {
    header("Location: login.php");
    exit(); // Ovo je važno kako bi se spriječilo izvršavanje ostatka koda nakon preusmjeravanja
}

include_once 'dbconfig.php';

$con = mysqli_connect($host, $username, $password, "maturski rad");

if ($con) {
    // echo "Uspješno uspostavljena konekcija s bazom podataka";
} else {
    echo "Greška pri uspostavljanju konekcije";
    exit(); // Odmah prekidamo izvršavanje ako nije uspostavljena konekcija
}

$id = $_SESSION['id'];

$query_stanari = "SELECT Stanari.*
FROM Stanovi
JOIN Stanari ON Stanovi.id_stana = Stanari.id_stana
JOIN Zgrade ON Stanovi.id_zgrade = Zgrade.id_zgrade
WHERE Zgrade.id_zgrade = (SELECT z.id_zgrade 
FROM Stanari 
JOIN Stanovi as s ON s.id_stana = stanari.id_stana 
JOIN zgrade as z ON z.id_zgrade = s.id_zgrade 
WHERE stanari.id_stanara = $id); ";

$result_stanari = mysqli_query($con, $query_stanari);

if (!$result_stanari) {
    echo "Greška pri izvršavanju upita";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style/style.css" type="text/css" />
    <title>Stanari zgrade</title>
</head>

<body>
    <center>
        <div id="header">
            <div id="content">
                <label>Stanari zgrade</label>
            </div>
            <div class="edit">
                <label id="back_btn"><a href="stanar_home.php?id=<?php echo $_SESSION['id']; ?>" id="a_back">Nazad</a></label>
            </div>
        </div>
        <div id="body">
            <div id="address">
                <!-- <?php echo $city . " " . $street . " " . $number; ?> -->
            </div>
            <div id="content">
                <table align="center">
                    <tr>
                        <th>Redni broj</th>
                        <th>Ime</th>
                        <th>Prezime</th>
                        <th>Broj telefona</th>
                        <th>Mejl</th>
                    </tr>
                    <?php
                    $br = 1;
                    while ($row = mysqli_fetch_assoc($result_stanari)) {
                        ?>
                        <tr>
                            <td><?php echo $br."."; ?></td>
                            <td><?php echo $row['Ime']; ?></td>
                            <td><?php echo $row['Prezime']; ?></td>
                            <td><?php echo $row['Broj_telefona']; ?></td>
                            <td><?php echo $row['Mejl']; ?></td>
                        </tr>
                    <?php
                        $br++;
                    }
                    ?>
                </table>
            </div>
        </div>
    </center>
</body>

</html>
