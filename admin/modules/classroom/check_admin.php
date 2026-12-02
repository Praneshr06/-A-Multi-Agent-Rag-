<?php
require_once("../../../include/initialize.php");
require_once("../../../include/platform.php");

global $mydb;

echo "<h3>Admin Authentication Debug</h3>";

// Check admin table
$mydb->setQuery("SELECT * FROM tblusers");
$admins = $mydb->loadResultList();
echo "<h4>Admin Users:</h4>";
foreach ($admins as $admin) {
    echo "<p>ID: {$admin->USERID}, Name: {$admin->NAME}, Email: {$admin->UEMAIL}, Type: {$admin->TYPE}</p>";
    echo "<p>Password Hash: {$admin->PASS}</p>";
}

// Test SHA1 hash
$password = "janobe";
$hash = sha1($password);
echo "<h4>Password Test:</h4>";
echo "<p>Password: {$password}</p>";
echo "<p>SHA1 Hash: {$hash}</p>";

// Test authentication
$mydb->setQuery("SELECT * FROM `tblusers` WHERE `UEMAIL` = 'janobe' and `PASS` = '{$hash}'");
$result = $mydb->loadSingleResult();
if ($result) {
    echo "<h4 style='color: green;'>Authentication SUCCESS!</h4>";
} else {
    echo "<h4 style='color: red;'>Authentication FAILED!</h4>";
}
?>
