<?php
$uName = $_POST['uName'] ?? '';
$pw = $_POST['pw'] ?? '';

$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

$sql = "SELECT * FROM memberPW WHERE UserName='$uName' AND PassWord=SHA1('$pw')";
$result = $conID->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $memberNo = $row['MemberNo'];

    echo "<!DOCTYPE html>";
    echo "<html>";
    echo "<head><title>Member Page</title></head>";
    echo "<body>";
    echo "<h1>Welcome Member, Member Number: $memberNo</h1>";
    echo "<p>Login was successful.</p>";
    echo "</body>";
    echo "</html>";
} else {
    header("Location: login.html?error=User name or password is wrong - Try again");
    exit();
}

$conID->close();
?>