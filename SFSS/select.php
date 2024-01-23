<?php 
// start the session
session_start();
include "getfile.php";

// Ensure data is loaded. This is only a problem if the url was directly loaded. Reroute if problematic.
if (!isset($_SESSION['username']) || !isset($_POST['filename'])){
    header('Location: view.php');
    exit;
}

// Get full path for file view / deletion
$full_path = getpath($_SESSION['username'], $_POST['filename']);

// For Viewing File
if (isset($_POST['view'])) {    
    // Now we need to get the MIME type (e.g., image/jpeg).  PHP provides a neat little interface to do this called finfo.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($full_path);

    // Finally, set the Content-Type header to the MIME type of the file, and display the file.
    header("Content-Type: ".$mime);
    header('content-disposition: inline; filename="'.$filename.'";');
    readfile($full_path);
    
// For Deleting the file
} else if (isset($_POST['delete'])) {
    unlink($full_path);
    header('Location: view.php');
    exit;
// Never really can be called, but if i missed something, route back to view just in case. 
} else {
    header('Location: view.php');
    exit;
}
?>