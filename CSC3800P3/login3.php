<?php
session_start();
$memberNo1 = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = $_POST['uName'];
    $password = $_POST['pw'];
    try {
        $conID = openDatabase();
        if (pwOK($conID, $username, $password, $memberNo1)) {
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            $_SESSION['memberno'] = $memberNo1;

            header('Location: memberInfoSalt.php?memberno=' . $memberNo1);
            exit;
        } else {
            $error = "User name or password is wrong- Try again";
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
function openDatabase() {
    $host = "localhost";
    $db = "ACMJonathan";
    $usr = "root";
    $pw = "";
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $usr, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
function pwOK($conID, $uName1, $pw1, &$memberNo1) {
    $SQL = "SELECT * FROM memberPW2 WHERE UserName = :username";
    $stmt = $conID->prepare($SQL);
    $stmt->bindParam(':username', $uName1, PDO::PARAM_STR);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return false;
    } else {
        $memberNo1 = $row['MemberNo'];
        $hpw = $row['PassWord'];
        $salt = $row['Salt'];

        if ($hpw != sha1($pw1 . $salt)) {
            return false;
        } else {
            return true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login 3</title>
    <style>
        body {
            display: grid;
            place-items: center;
            height: 100vh;
            margin: 0;
        }
    </style>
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
                <td><input name="pw" type="text" required></td>
            </tr>
            <tr>
                <td><input name="login" value="login" type="submit"></td>
                <td><input type="reset"></td>
            </tr>
        </table>
    </form>
</body>
</html>