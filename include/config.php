<?php
session_start();
define('DB_SERVER','localhost');
define('DB_USER','root');
define('DB_PASS' ,'');
define('DB_NAME', 'myhmsdb');
$con = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);
if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function display_specs() {
    global $con;
    $query = "SELECT DISTINCT spec FROM doctb ORDER BY spec";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_array($result)) {
        echo '<option value="'.htmlspecialchars($row['spec']).'">'.htmlspecialchars($row['spec']).'</option>';
    }
    mysqli_stmt_close($stmt);
}

function display_docs() {
    global $con;
    $query = "SELECT username, docFees, spec FROM doctb ORDER BY username";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_array($result)) {
        echo '<option value="'.htmlspecialchars($row['username']).'" data-value="'.htmlspecialchars($row['docFees']).'" data-spec="'.htmlspecialchars($row['spec']).'">'.htmlspecialchars($row['username']).'</option>';
    }
    mysqli_stmt_close($stmt);
}
?>
