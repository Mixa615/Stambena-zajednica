<?php

session_start();

include_once 'dbconfig.php';

$con=mysqli_connect("$host","$username","$password","maturski rad") or die("Couldn't connect");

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
    <title>Login</title>
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">
        
    </script>
</head>
<body>
    <center>
        <div class="container">
            <div class="box form-box">
                <?php
                if(isset($_POST['submit'])){


                    $mail = $_POST['mail'];
                    $password = $_POST['password'];

                    // Izvršavanje upita za pronalaženje korisnika
                    $upit = "SELECT * FROM Korisnici WHERE Mejl = '$mail' AND Lozinka = '$password'";
                    $result = mysqli_query($con, $upit);

                    $upit_admin = "SELECT * FROM Admini WHERE Mejl = '$mail' AND Lozinka = '$password'";
                    $result_admin = mysqli_query($con, $upit_admin);

                    if(mysqli_num_rows($result) == 1) {
                        $row = mysqli_fetch_assoc($result);
                        $_SESSION['type'] = $row['Vrsta_korisnika'];
                        $id = $row['id_korisnika'];
                        $_SESSION['password'] = $row['Lozinka'];
                        $_SESSION['mail'] = $row['Mejl'];

                        if($_SESSION['type'] === 'Upravnik'){
                            $upit = "SELECT u.id_upravnika FROM Upravnici AS u WHERE u.Mejl = '$mail';";
                            $result = mysqli_query($con, $upit);
                            $row = mysqli_fetch_assoc($result);
                            $id = $row['id_upravnika'];
                        }
                        else if($_SESSION['type'] === 'Stanar'){
                            $upit = "SELECT s.id_stanara FROM Stanari AS s WHERE s.Mejl = '$mail';";
                            $result = mysqli_query($con, $upit);
                            $row = mysqli_fetch_assoc($result);
                            $id = $row['id_stanara'];
                        }
                        $_SESSION['id'] = $id;
                        if($_SESSION['type'] === 'Upravnik') {
                            header("Location: upravnik_home.php?id=".$_SESSION['id']);
                            exit;
                        } 
                        else if($_SESSION['type'] === 'Stanar') {
                            header("Location: stanar_home.php?id=".$_SESSION['id']);
                            exit;
                        } 
                    }
                    else if(mysqli_num_rows($result_admin) == 1){
                        $upit = "SELECT a.id_admina FROM Admini AS a WHERE a.Mejl = '$mail' AND a.Lozinka = '$password'";
                        $result = mysqli_query($con, $upit);
                        $row = mysqli_fetch_assoc($result);
                        $id = $row['id_admina'];
                        $_SESSION['id'] = $id;
                        echo "<div class='message'>
                                <p>Hellloo</p>
                                </div> <br>";
                        echo "<a href='login.php'><button class='btn'>Go Back</button";
                        header("Location: admin_home.php?id=".$_SESSION['id']);
                        $_SESSION['type'] = 'Admin';
                        exit;
                    }
                    else{
                        echo "<div class='message'>
                                <p>Wrong Mail or Password</p>
                                </div> <br>";
                        echo "<a href='login.php'><button class='btn'>Go Back</button";
                    }
                }
                else{
                    ?>
                    <header> Login</header>
                    <form action="" method="post">
                    <div class="field input">
                        <label for="username">Mail</label>
                        <input type="text" name="mail" id="mail" required>
                    </div>
                    <div class="field input">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <div class="field">
                        <input type="submit" class="btn" name="submit" value="Login">
                    </div>
                    <div class="links">
                        Don't have an account? <a href="register.php">Sign Up Now</a>
                    </div>
                </form>
            <?php } ?>                
            </div>
        </div>
    </center>
</body>
</html>