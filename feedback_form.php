<?php
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: feedback.php");
    exit;
}

$fname = trim($_POST["fname"] ?? "");
$lname = trim($_POST["lname"] ?? "");
$mailid = trim($_POST["mailid"] ?? "");
$country = trim($_POST["country"] ?? "");
$subject = trim($_POST["subject"] ?? "");

if($fname === "" || $lname === "" || $mailid === "" || $country === "" || $subject === ""){
    http_response_code(400);
    exit("Please complete all feedback fields.");
}

if(!filter_var($mailid, FILTER_VALIDATE_EMAIL)){
    http_response_code(400);
    exit("Please provide a valid email address.");
}

$connection = mysqli_connect("localhost", "root", "", "feedback_db");
if(!$connection){
    http_response_code(500);
    exit("Feedback could not be saved because the database is unavailable.");
}

$statement = mysqli_prepare(
    $connection,
    "INSERT INTO feedback_form (fname, lname, mailid, country, subject) VALUES (?, ?, ?, ?, ?)"
);
if(!$statement){
    http_response_code(500);
    exit("Feedback could not be saved.");
}

mysqli_stmt_bind_param($statement, "sssss", $fname, $lname, $mailid, $country, $subject);
if(!mysqli_stmt_execute($statement)){
    http_response_code(500);
    exit("Feedback could not be saved.");
}

mysqli_stmt_close($statement);
mysqli_close($connection);

header("Location: feedback.php?submitted=1");
exit;
