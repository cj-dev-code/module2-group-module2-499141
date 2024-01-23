<?php
// Load session
session_start();

// Ensure data is loaded. Redirect if not.
if (!isset($_SESSION['username']) || !isset($_FILES['uploadedfile'])){
	header('Location: view.php');
	exit;
}

// Load data
$filename = basename($_FILES['uploadedfile']['name']);
$username = $_SESSION['username'];

// Include helper file
include "getfile.php";

// Get full path
$full_path = getpath($username, $filename);

// Upload the file from client to server and redirect to view. 
if( move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $full_path) ){
	header("Location: view.php");
	exit;
// No need for a status message, since the view.php indicates success.
}else{
	header("Location: view.php");
	exit;
}

?>