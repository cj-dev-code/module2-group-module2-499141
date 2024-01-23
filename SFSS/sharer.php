<?php
// Start a session
session_start();

// For Debugging
ini_set('display_errors',1);
error_reporting(E_ALL);

// include helper file
include "getfile.php";

// Ensure data is loaded. This is only a problem if the url was directly loaded. Reroute if problematic.
if (!isset($_SESSION['username']) || !isset($_POST['share_what']) || !isset($_POST['share_to'])){
        header('Location: view.php');
        exit;
    }

// Get relevant data
$filename = $_POST['share_what'];
$src_full_path = getpath($_SESSION['username'], $filename);
$dest_full_path = getpath($_POST['share_to'], $filename);

// If the target filename is not in the dest. path, attempt a copy. If copy succeeds, route to view. 
if( (!file_exists($dest_full_path)) && copy($src_full_path, $dest_full_path) ){
        printf('success');
        header("Location: view.php");
        exit;

// Else, say the issue and redirect.
}else{
        printf('They already have a file named that! No can do!');
        header('Refresh: 3; URL=http://ec2-54-208-38-36.compute-1.amazonaws.com/module_2/view.php');
        exit;
}
?>


