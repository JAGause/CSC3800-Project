<?php
if (isset($_GET['memberno'])) {
    $memberno = $_GET['memberno'];
}


function openDatabase(&$conID){
    $host = "localhost"; 
    $db = "ACMJonathan";   // ✅ YOUR DB NAME
    $usr = "root"; 
    $pw = "";
    
    $conID = new mysqli($host, $usr, $pw, $db);

    if ($conID->connect_error) {
        die("Connection failed: " . $conID->connect_error);
    } 
}

function getMemberInfo($conID, &$fName, &$lName, &$deposit, $memberno){
    $SQL = "SELECT * FROM member WHERE MemberNo = $memberno";  // ✅ YOUR TABLE
    $result = $conID->query($SQL);

    if (!$result) { 
        die("Query Error: " .$SQL. " :" .$conID->connect_error);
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

function createMemberInfoHTML($fName, $lName, $deposit){
    echo "<!DOCTYPE html>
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
                <th>Name</th>
                <th>Deposit</th>
            </tr>
            <tr>
                <td>" . $fName . "</td>
                <td>" . $lName . "</td>
                <td>" . $deposit . "</td>
            </tr>
        </table>
    </body>
    </html>";
}

openDatabase($conID);

if (getMemberInfo($conID,$fName, $lName, $deposit, $memberno)) {    
    createMemberInfoHTML($fName, $lName, $deposit);
} else {
    echo "<h1> Your information not available- Contact the secretary </h1>"; 
}

$conID->close();    
?>