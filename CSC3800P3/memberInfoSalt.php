<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: loginSalt.php');
    exit;
}
$username = $_SESSION['username'];
$memberno = $_SESSION['memberno'];
$conID = null; $fName = ''; $lName = ''; $deposit = '';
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
function getMemberInfo($conID, &$fName, &$lName, &$deposit, $memberno){
    $SQL = "SELECT * FROM member WHERE MemberNo = $memberno";
    $result = $conID->query($SQL);
    if (!$result) {
        die("Query Error: " . $SQL . " :" . $conID->connect_error);
    } else {
        $row = $result->fetch_array();

        if (!$row){
            return false;
        } else {
            $fName = $row['FirstName'];
            $lName = $row['LastName'];
            $deposit = $row['Deposit'];
            $result->close();
            return true;
        }
    }
}
openDatabase($conID);
if (!getMemberInfo($conID, $fName, $lName, $deposit, $memberno)) {
    echo "<h1>Your information is not available - Contact the secretary</h1>";
    exit;
}
$conID->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Member Information</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Member Information</h1>
    <table>
        <tr>
            <th>Member Number</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Deposit</th>
        </tr>
        <tr>
            <td><?php echo $memberno; ?></td>
            <td><?php echo htmlspecialchars($fName); ?></td>
            <td><?php echo htmlspecialchars($lName); ?></td>
            <td><?php echo htmlspecialchars($deposit); ?></td>
        </tr>
    </table>
    <a href="logout.php">Logout</a>
</body>
</html>