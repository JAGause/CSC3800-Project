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
    $response = file_get_contents("http://localhost/CSC3800P2T1/memberInfo2T1.php?memberno=" . $memberNo);
echo $response;
    
} else {
    header("Location: login2T1.html?error=User name or password is wrong - Try again");
    exit();
}

$conID->close();
?>