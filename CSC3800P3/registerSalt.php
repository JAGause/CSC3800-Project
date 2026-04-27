<?php
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $deposit = $_POST['deposit'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $conID = new mysqli("localhost", "root", "", "ACMJonathan");
    if ($conID->connect_error) {
        die("Connection failed: " . $conID->connect_error);
    }
    if (usernameTaken($conID, $username)) {
        $error = 'Username is already taken. Choose a different username';
    } else {
        if (write($conID, $fname, $lname, $email, $username, $password, $deposit)) {
            header('Location: loginSalt.php?msg=Given information is stored successfully - now login to start your session');
            exit;
        }
    }
    $conID->close();
}
function usernameTaken($conID, $uName) {
    $sql = "SELECT * FROM memberPW2 WHERE UserName = '$uName'";
    $result = $conID->query($sql);
    return $result->num_rows > 0;
}
function write($conID, $fName, $lName, $eMail, $uName, $pw, $deposit) {
    $salt = bin2hex(random_bytes(16));
    $hashed_password = sha1($pw . $salt);
    $sql = "INSERT INTO memberPW2 (UserName, PassWord, eMail, salt)
            VALUES ('$uName', '$hashed_password', '$eMail','$salt')";
    if ($conID->query($sql) === TRUE) {
        $lastMemberNo = $conID->insert_id;
    } else {
        echo "Error: " . $sql . "<br>" . $conID->error;
        return false;
    }
    $sql = "INSERT INTO member2 (MemberNo, FirstName, LastName, Deposit)
            VALUES ('$lastMemberNo', '$fName', '$lName', '$deposit')";
    if ($conID->query($sql) === TRUE) {
        return true;
    } else {
        echo "Error: " . $sql . "<br>" . $conID->error;
        return false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="ACM">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ACM Registration Page</title>
    <style>
    body {
        display: grid;
        place-items: center;
        height: 100vh;
        margin: 0;
    }
</style>
    <style>
        table, tr, td {
            border: 2px solid black;
        }
    </style>
    <script>
        function validate() {
            var letters = /^[A-Za-z]+$/;
            var firstname = document.getElementById("fname").value;
            var lastname = document.getElementById("lname").value;
            var email = document.getElementById("email").value;
            if (!firstname.match(letters)) {
                alert("Not a valid First Name");
                return false;
            }
            if (!lastname.match(letters)) {
                alert("Not a valid Last Name");
                return false;
            }
            let atPos = email.lastIndexOf("@");
            if (atPos === -1) {
                alert("Invalid email format");
                return false;
            }
            let domain = email.substring(atPos).toLowerCase();
            if (domain !== "@uncp.edu") {
                alert("Email must be a UNCP email");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <h1>Registration Form</h1>
    <p style="color: red;"><?php if ($error) echo $error; ?></p>
    <form name="myForm" onsubmit="return validate()" method="post">
        <table>
            <tr>
                <td><label for="fname">First Name:</label></td>
                <td><input type="text" id="fname" name="fname" value="<?php echo isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : ''; ?>" required></td>
            </tr>
            <tr>
                <td><label for="lname">Last Name:</label></td>
                <td><input type="text" id="lname" name="lname" value="<?php echo isset($_POST['lname']) ? htmlspecialchars($_POST['lname']) : ''; ?>" required></td>
            </tr>
            <tr>
                <td><label for="email">Email:</label></td>
                <td><input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required></td>
            </tr>
            <tr>
                <td><label for="username">Select Username:</label></td>
                <td><input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required></td>
            </tr>
            <tr>
                <td><label for="password">Select Password:</label></td>
                <td><input type="password" id="password" name="password" required></td>
            </tr>
            <tr>
                <td><label for="deposit">Deposit:</label></td>
                <td><input type="number" id="deposit" name="deposit" step="0.01" value="<?php echo isset($_POST['deposit']) ? htmlspecialchars($_POST['deposit']) : ''; ?>" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="reset" value="Reset">
                    <input type="submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>