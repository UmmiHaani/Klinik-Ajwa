<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Klinik Ajwa</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<body>

<?php
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $un = false;
    $p = false;

    if (!empty($_POST['ID'])) {
        $un = mysqli_real_escape_string($connect, $_POST['ID']);
    } else {
        echo '<p class="error">You forgot to enter your ID.</p>';
    }

    if (!empty($_POST['Password'])) {
        $p = mysqli_real_escape_string($connect, $_POST['Password']);
    } else {
        echo '<p class="error">You forgot to enter your password.</p>';
    }

    if ($un && $p) {
        $sq = "SELECT ID, FirstName, LastName, Specialization, Password FROM Doktor WHERE ID = '$un' AND Password = '$p'";
        $result = mysqli_query($connect, $sq);

        if ($result && mysqli_num_rows($result) == 1) {
            session_start();
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $_SESSION['ID'] = $row['ID'];
            $_SESSION['FirstName'] = $row['FirstName'];
            $_SESSION['LastName'] = $row['LastName'];
            $_SESSION['Specialization'] = $row['Specialization'];
            $_SESSION['Password'] = $row['Password'];
            mysqli_free_result($result);
            mysqli_close($connect);
            header('Location: listDoktor.php');
            exit();
        }

        if ($result) {
            mysqli_free_result($result);
        }
        echo '<p class="error">The username and password entered do not match our records.<br />Perhaps you need to register — use the Register link for doctors.</p>';
    } else {
        echo '<p class="error">Please try again.</p>';
    }

    mysqli_close($connect);
}
?>

<h2 align="center">LOGIN</h2>

<form action="login.php" method="post">

    <p><label class="label" for="ID"> ID: </label>
    <input id="ID" type="text" name="ID" size="6" maxlength="6"
    value="<?php if (isset($_POST['ID'])) {
        echo htmlspecialchars($_POST['ID'], ENT_QUOTES, 'UTF-8');
    } ?>" /></p>

    <p><label class="label" for="Password"> Password: </label>
    <input id="Password" type="password" name="Password" size="15" maxlength="60"
    value="<?php if (isset($_POST['Password'])) {
        echo htmlspecialchars($_POST['Password'], ENT_QUOTES, 'UTF-8');
    } ?>" />
    </p>
    <p>&nbsp;</p>
    <p align="left"><input id="submit" type="submit" name="submit" value="Login" /></p>
    <p align="left"><input id="reset" type="reset" name="reset" value="Clear" /></p>
</form>

<p align="center">Don't have an account? <a href="registerDoktor.php">Register as doctor</a></p>
<p align="center"><a href="register.php">Register patient</a> · <a href="ListPesakit.php">Patient list</a></p>

</body>
</html>
