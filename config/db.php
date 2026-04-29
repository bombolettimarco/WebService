<?php
$conn = new mysqli("localhost", "root", "", "sport");
if ($conn->connect_error) {
    die("Connessione fallita");
}
?>