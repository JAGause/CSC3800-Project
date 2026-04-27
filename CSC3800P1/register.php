<?php
// This program is created by Jonathan Gause on April 7, 2026

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $deposit = $_POST['deposit'] ?? '';
}

// connect to database
$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

// check if username already exists
$sql = "SELECT * FROM memberPW WHERE UserName='$username'";
$result = $conID->query($sql);

if ($result->num_rows > 0) {
    header("Location: register.html?msg=Username already taken. Choose another.");
    exit();
}

// hash password
$hashed_password = sha1($password);

// insert into memberPW
$sql1 = "INSERT INTO memberPW (UserName, PassWord, eMail)
         VALUES ('$username', '$hashed_password', '$email')";

if ($conID->query($sql1) === TRUE) {

    // get auto-generated MemberNo
    $lastMemberNo = $conID->insert_id;

    // insert into member table
    $sql2 = "INSERT INTO member (MemberNo, FirstName, LastName, Deposit)
             VALUES ('$lastMemberNo', '$fname', '$lname', '$deposit')";

    if ($conID->query($sql2) === TRUE) {
        header("Location: login.html?msg=Registration successful. Please login.");
        exit();
    } else {
        echo "Error inserting into member: " . $conID->error;
    }

} else {
    echo "Error inserting into memberPW: " . $conID->error;
}

$conID->close();
?>