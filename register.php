<?php
// echo "<pre>";
// print_r($_POST);
// echo "</pre>";
if (!isset($_POST['submit'])) {
    die("Invalid Access");
}

$fullName = isset($_POST['fullName']) ? $_POST['fullName'] : '';
$email = $_POST['email'];
$password = $_POST['password'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$placeOfBirth = $_POST['placeOfBirth'];
$phoneNumber = $_POST['phoneNumber'];
$address = $_POST['address'];
require_once __DIR__ . '/database.php';



$savedata = $connection->prepare("INSERT INTO users(name,email,gender,password,phone_number,address,date_of_birth,place_of_birth)
VALUES(?,?,?,?,?,?,?,?)");
$savedata->bind_param("ssssssss", $fullName, $email, $gender, $password, $phoneNumber, $address, $dob, $placeOfBirth);
$savedata->execute();
if ($savedata->affected_rows == 1) {
    echo "Registration Successful";
} else {
    echo "Registration Failed";
}