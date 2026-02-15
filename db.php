<?php
$conn = new mysqli("localhost","root","","local_ecom");

if($conn->connect_error){
    die("Connection Failed");
}
?>