<?php
include("../config/db.php");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO utenti VALUES (NULL, '$username', '$password')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "registrato"]);
} else {
    echo json_encode(["status" => "errore"]);
}
?>