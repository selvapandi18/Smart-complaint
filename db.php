<?php
$conn = new mysqli('localhost','root','','smartcomplaints',3307);
if($conn->connect_error){ die('DB Error' .$conn->connect_error); }
?>