<?php
session_start();
$memberNo1 = '';
$error = '';
$conID = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = $_POST['uName'];
    $password = $_POST['pw'];
    openDatabase($conID);
    if (pwOK($conID, $username, $password, $memberNo1)) {
        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        $_SESSION['memberno'] = $memberNo1;
        header('Location: memberInfoSalt.php');
        exit;
    } else {
        $error = "User name or password is wrong- Try again";
    }
    $conID->close();
}
function openDatabase(&$conID){
    $host = "localhost";
    $db = "ACMJonathan";
    $usr = "root";
    $pw = "";
    $conID = new mysqli($host, $usr, $pw, $db);
    if ($conID->connect_error) {
        die("Connection failed: " . $conID->connect_error);
    }
}
function pwOK($conID, $uName1, $pw1, &$memberNo1){
    $SQL = "SELECT * FROM memberPW2 WHERE UserName = '$uName1'";
    $result = $conID->query($SQL);

    if (!$result) {
        die("Query Error: " . $SQL . " :" . $conID->connect_error);
    } else {
        $row = $result->fetch_array();
        if (!$row){
            return false;
        } else {
            $memberNo1 = $row['MemberNo'];
            $hpw = $row['PassWord'];
            $salt = $row['Salt'];

            if ($hpw != sha1($pw1 . $salt)) {
                return false;
            } else {
                $result->close();
                return true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Salt</title>
    <style>
        body {
            display: grid;
            place-items: center;
            height: 100vh;
            margin: 0;
        }
    </style>
    <script>
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const msg = urlParams.get('msg');
            if (msg) {
                document.getElementById('msg').textContent = msg;
            }
        }
    </script>
</head>
<body>
    <p style="color: red;"><?php if ($error) echo $error; ?></p>
    <form method="post">
        <table border="1">
            <tr>
                <td>User name:</td>
                <td><input name="uName" type="text" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input name="pw" type="password" required></td>
            </tr>
            <tr>
                <td><input name="login" value="login" type="submit"></td>
                <td><input type="reset"></td>
            </tr>
        </table>
    </form>
    <hr>
    <p id="msg">If you are new, you have to <a href="registerSalt.html">register</a> here</p>
</body>
</html>