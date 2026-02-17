<?php
if (!isset($_SESSION)) {
    session_start();
}

include('dbConnection1.php');

date_default_timezone_set('Asia/Calcutta');

$currentdate = date('d-m-Y');
$date = date('Y-m-d');
$time = date("H:i:s");

$_SESSION['TIMESET'] = $date;

$username = trim($_POST["username"]);
$password = trim($_POST["password"]);

if ($username == "" || $password == "") {
    echo "<script>alert('You did not enter the required information'); window.location.href='index.php';</script>";
    exit();
}

$sql7 = mysql_query("SELECT * FROM secr WHERE user='$username'");
echo("SELECT * FROM secr WHERE user='$username'");
if (!$sql7) {
    die("Query Error: " . mysql_error());
}

$n7 = mysql_num_rows($sql7);

if ($n7 > 0) {
    $loginSuccess = false;

    while ($row7 = mysql_fetch_array($sql7)) {
        $passwordnew = $row7['password'];
        $utype = $row7['utype'];

        if ($password === $passwordnew) {
            // Set session variables
            $_SESSION["username"] = $username;

            if ($utype == 'P') {
                $_SESSION["status"] = 'PMT';
            } elseif ($utype == 'T') {
                $_SESSION["status"] = 'TMP';
            } else {
                $_SESSION["status"] = 'UNKNOWN';
            }

            // Insert login record
            $sql1 = mysql_query("SELECT MAX(sno) AS sno FROM login");
            $row1 = mysql_fetch_array($sql1);
            $sno = $row1['sno'] + 1;

            mysql_query("INSERT INTO login(sno, user, logindate, logintime) VALUES ('$sno', '$username', '$date', '$time')");

            // Redirect to homepage
            echo "<script>window.location.href='homepage.php';</script>";
            $loginSuccess = true;
            break;
        }
    }

    if (!$loginSuccess) {
       echo "<script>alert('Entered User ID or Password is wrong'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('Entered User ID or Password is wrong'); window.location.href='index.php';</script>";
}
?>
