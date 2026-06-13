<?php
include_once 'dbconfig.php';

$con = mysqli_connect("localhost","root", "", "maturski rad");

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
    <title>Sign Up  </title>
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">
        function toggleFields() {

        }
        window.onload = function() {
            toggleFields(); // Poziv funkcije pri učitavanju stranice
        };
        function login(){
            window.location.href='login.php';
        }
    </script>
</head>
<body>
    <center>
        <div class="container">
            <div class="box form-box">
                <?php
                if(isset($_POST['submit'])){    
                    $jmbg = $_POST['jmbg'];
                    $mail = $_POST['mail'];
                    $password = $_POST['password'];
                    $type = $_POST['type'];
                    $verify_query = mysqli_query($con, "SELECT Mejl FROM Korisnici WHERE Mejl='$mail'");

                    if(mysqli_num_rows($verify_query) != 0){
                        echo "<div calss='message'>
                                <p>This email is used, Try another One Please!</p>
                              </div> <br>";
                        echo "<a href='javascript:self.history.back()'><buttno class = 'btn'>Go Back</button";
                    }
                    else{
                        if($type === 'Upravnik'){
                            $upit = "SELECT u.* FROM Upravnici AS u WHERE u.JMBG = $jmbg;";
                            $res = mysqli_query($con, $upit);
                            if(mysqli_fetch_assoc($res) != null && $row['Mejl'] == $mail){
                                $row = mysqli_fetch_assoc($res);
                                mysqli_query($con, "INSERT INTO Korisnici(Mejl, Lozinka, JMBG, Vrsta_korisnika) VALUES('$mail', '$password', '$jmbg', '$type')") or die("Doslo je do greske");
                            }
                            else{
                                echo "<div calss='message'>
                                <p>Wrong Mail or JMBG</p>
                                </div> <br>";
                                echo "<a href='javascript:self.history.back()'><buttno class = 'btn'>Go Back</button";
                            }
                        }
                        else if($type === 'Stanar'){
                            $upit = "SELECT s.* FROM Stanari AS s WHERE s.JMBG = $jmbg;";
                            $res = mysqli_query($con, $upit);
                            if(mysqli_fetch_assoc($res) != null && $row['Mejl'] == $mail){
                                $row = mysqli_fetch_assoc($res);
                                mysqli_query($con, "INSERT INTO Korisnici(Mejl, Lozinka, JMBG, Vrsta_korisnika) VALUES('$mail', '$password', '$jmbg', '$type')") or die("Doslo je do greske");
                            }
                            else{
                                echo "<div calss='message'>
                                <p>Wrong Mail or JMBG</p>
                                </div> <br>";
                                echo "<a href='javascript:self.history.back()'><buttno class = 'btn'>Go Back</button";
                            }
                        }
                        else{
                            echo "<div class='message'>
                            <p>Registration successfully!</p>
                            </div> <br>";
                            echo "<button class='btn' name='login' onclick='login()'>Log In</button>";
                        }
                        
                    }
                    
                }
                else{
                    ?>
                
                <form action="" method="post">
                    <header> Sign up</header>
                    <div class="field input">
                        <label for="mail">Mail</label>
                        <input type="text" name="mail" id="mail" autocomplete="off" required>
                    </div>
                    <div class="field input">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" autocomplete="off" required>
                    </div>
                    <div class="field input">
                        <label for="jmbg">JMBG</label>
                        <input type="text" name="jmbg" id="jmbg" required>
                    </div>
                    <div class="radio">
                        <div class="input">
                            <label for="stanar" class="tip_text">Stanar</label>
                            <input type="radio" name="type" id="stanar" value="Stanar" onchange="toggleFields()">
                        </div>
                        <div class="input">
                            <label for="upravnik" class="tip_text">Upravnik</label>
                            <input type="radio" name="type" id="upravnik" value="Upravnik" onchange="toggleFields()">
                        </div>
                    </div>
                    <div class="field">
                        <input type="submit" class="btn" name="submit" value="Register">
                    </div>
                    <div class="links">
                        Already have an account? <a href="login.php">Login Now</a>
                    </div>
                </form>
            </div>
        <?php } ?>
        </div>
    </center>
</body>
</html>