<?php
    session_start();

    $con = mysqli_connect("localhost","root", "", "maturski rad") or die("Couldn't connect");
    if(!isset($_SESSION['id'])){
        header("Location: login.php");
    }
    $id = $_SESSION['id'];
    if($_SESSION['type'] === 'Upravnik')
    {
        $upit = "SELECT * FROM Upravnici WHERE id_upravnika = $id";
    }
    else if($_SESSION['type'] === 'Stanar'){
        $upit = "SELECT * FROM Stanari WHERE id_stanara = $id";
    }
    else if($_SESSION['type'] === 'Admin'){
        $upit = "SELECT * FROM Admini WHERE id_admina = $id";
    }
    $res = mysqli_query($con, $upit);
    $row = mysqli_fetch_assoc($res);
    $firstname = $row['Ime'];
    $lastname = $row['Prezime'];
    $mail = $row['Mejl'];

    if($_SESSION['type'] !== 'Admin'){
        $phone = $row['Broj_telefona'];
        $id_korisnika = $row['id_korisnika'];
        $upit = "SELECT * FROM Korisnici AS k WHERE k.id_korisnika = $id_korisnika;";
        $res = mysqli_query($con, $upit);
        $row = mysqli_fetch_assoc($res);
    }
    $_SESSION['password'] = $row['Lozinka'];
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style/style.css" type="text/css"/>
    <script type="text/javascript">
        var userType = "<?php echo $_SESSION['type'];?>";
        window.update_id = function(id)
        {
            if(confirm("Sigurni ste da zelite promenu podataka ?"))
            {
                if(userType  === "Upravnik"){
                    $edit_query = mysqli_query($con, "UPDATE Upravnici SET Ime='$firstname', Prezime='$lastname', Mejl='$mail' WHERE id_upravnika=$id") || die("error occured");
                    mysqli_query($con, "UPDATE Korisnici SET Lozinka = '$newPassword' WHERE id_korisnika = $id_korisnika");
                    window.location.href='upravnik_home.php?id='+id;
                    end();
                }
                else if (userType  === "Stanar"){
                    $edit_query = mysqli_query($con, "UPDATE Upravnici SET Ime='$firstname', Prezime='$lastname', Mejl='$mail' WHERE id_upravnika=$id") || die("error occured");
                    mysqli_query($con, "UPDATE Korisnici SET Lozinka = '$newPassword' WHERE id_korisnika = $id_korisnika");
                    window.location.href='stanar_home.php?id='+id;
                    end();
                }
                else{
                    window.location.href='admin_home.php?id='+id;
                    end();
                }
            }
        }
        window.cancel_id = function(id)
        {
            if(confirm('Da li sigurno zelite da odustanete u promeni informacija?'))
            {
                if(userType === "Upravnik"){
                    window.location.href='upravnik_home.php?id='+id;
                    end();
                }
                else if(userType === "Stanar"){
                    window.location.href='stanar_home.php?id='+id;
                    end();
                }
                else{
                    window.location.href='admin_home.php?id='+id;
                    end();
                }
            }
        }
    </script>
    <title>Change Profile</title>
</head>
<body>
    <center>
        <div class="container">
            <div class="box form-box">
                <?php
                    if(isset($_POST['submit'])){
                        $firstname = $_POST['firstname'];
                        $lastname = $_POST['lastname'];
                        $mail = $_POST['mail'];
                        $oldPassword = $_POST['oldPassword'];
                        $newPassword = $_POST['newPassword'];

                        $id = $_SESSION['id'];

                        if($oldPassword === $_SESSION['password']){
                            if($oldPassword === $newPassword){
                                echo "<div class='message'>
                                        <p>New password can't be old password</p>
                                      </div> <br>";
                                if($_SESSION['type'] === 'Upravnik'){
                                    echo "<a href='upravnik_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                    exit();
                                }
                                else if($_SESSION['type'] === 'Stanar'){
                                    echo "<a href='stanar_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                    exit();
                                } 
                                else{
                                    echo "<a href='admin_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                    exit();
                                }
                            }
                            else{
                                if($_SESSION['type'] === 'Upravnik')
                                {
                                    $edit_query = mysqli_query($con, "UPDATE Upravnici SET Ime='$firstname', Prezime='$lastname', Mejl='$mail' WHERE id_upravnika=$id") or die("error occured");
                                    mysqli_query($con, "UPDATE Korisnici SET Lozinka = '$newPassword' WHERE id_korisnika = $id_korisnika");
                                }
                                else if($_SESSION['type'] === 'Stanar'){
                                    $edit_query = mysqli_query($con, "UPDATE Stanari SET Ime='$firstname', Prezime='$lastname', Mejl='$mail' WHERE id_stanara=$id") or die("error occured");
                                    mysqli_query($con, "UPDATE Korisnici SET Lozinka = '$newPassword' WHERE id_korisnika = $id_korisnika");
                                }
                                else{
                                    $edit_query = mysqli_query($con, "UPDATE Admini SET Ime='$firstname', Prezime='$lastname', Mejl='$mail' WHERE id_admina=$id") or die("error occured");
                                    mysqli_query($con, "UPDATE Admini SET Ime='$firstname', Prezime='$lastname', Mejl='$mail', Lozinka = '$newPassword' WHERE id_admina = $id");
                                }
                                if($edit_query){
                                echo "<div class='message'>
                                        <p>Profile Updated!</p>
                                      </div> <br>";
                                $_SESSION['password'] = $newPassword;
                                $_SESSION['firstname'] = $firstname;
                                $_SESSION['lastname'] = $lastname;
                                $_SESSION['mail'] = $mail;
                                if($_SESSION['type'] === 'Upravnik'){
                                    echo "<a href='upravnik_home.php?id=<?php echo $id; ?>' class='btn'>Go Home</a>";
                                    exit();
                                }
                                else if($_SESSION['type'] === 'Stanar'){
                                    echo "<a href='stanar_home.php?id=<?php echo $id; ?>' class='btn'>Go Home</a>";
                                    exit();
                                } 
                                else{
                                    echo "<a href='admin_home.php?id=<?php echo $id; ?>' class='btn'>Go Home</a>";
                                    exit();
                                }
                                }
                                else{
                                    echo "<div class='message'>
                                            <p>An error occured.</p>
                                          </div> <br>";
                                    if($_SESSION['type'] === 'Upravnik'){
                                        echo "<a href='upravnik_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                        exit();
                                    }
                                    else if($_SESSION['type'] === 'Stanar'){
                                        echo "<a href='stanar_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                        exit();
                                    } 
                                    else{
                                        echo "<a href='admin_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                        exit();
                                    }
                                }
                            }
                        }
                        else{
                            echo "<div class='message'>
                                    <p>Incorrect old password</p>
                                  </div> <br>";
                            if($_SESSION['type'] === 'Upravnik'){
                                echo "<a href='upravnik_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                exit();
                            }
                            else if($_SESSION['type'] === 'Stanar'){
                                echo "<a href='stanar_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                exit();
                            } 
                            else{
                                echo "<a href='admin_home.php?id=<?php echo $id; ?>' class='btn'>Go Back</a>";
                                exit();
                            }
                        }
                    }
                    else{
                        ?>
                        <header> Change profile</header>
                        <form action="" method="post" class="edit">
                        <div class="field input">
                            <label for="firstname">First name</label>
                            <input type="text" name="firstname" id="firstname" value="<?php echo $firstname;?>" autocomplete="off" required>
                        </div>
                        <div class="field input">
                            <label for="lastname">Last name</label>
                            <input type="text" name="lastname" id="lastname" value="<?php echo $lastname;?>" autocomplete="off" required>
                        </div>
                        <div class="field input">
                            <label for="mail">Mail</label>
                            <input type="text" name="mail" id="mail" value="<?php echo $mail;?>" autocomplete="off "required>
                        </div>
                        <div class="field input">
                            <label for="oldPassword">Old Password</label>
                            <input type="password" name="oldPassword" id="oldPassword" require>
                        </div>
                        <div class="field input">
                            <label for="newPassword">New Password</label>
                            <input type="password" name="newPassword" id="newPassword" required>
                        </div>
                        <div class="field">
                            <input type="submit" class="btn" id="update" name="submit" value="Update" onclick="update_id('<?php echo $_SESSION['id']; ?>')">
                        </div>
                        </form>
                        <div class="field">
                            <button class="btn" name="cancel" onclick="cancel_id('<?php echo $_SESSION['id']; ?>')">
                                Cancel
                            </button>
                        </div>
                        <?php
                    }
                    ?>
            </div>
        </div>
    </center>
</body>
</html>