<?php
// start a session and welcome the user. Escape output.
session_start();
printf("Welcome, ".htmlentities($_SESSION['username']));

// get the user's uploads for later usage.
$res = scandir("/srv/uploads/".$_SESSION['username']);

// Handle logout functionality
if (isset($_POST['logout'])){
    session_destroy();
    header('Location: login.php');
    exit;
}

// Reroute to login if view.php was loaded outside of site flow.
if (!isset($_SESSION['username'])){
    session_destroy();
    header('Location: login.php');
    exit;
}
?>


<html>
    <body>
    <!-- FILE VIEW & DELETE -->
    <form method = "post" action = "select.php">
        <h4>SELECT FILE</h4>
        <!-- Selection box populated with filenames of user's uploads. -->
        <select name = "filename" MULTIPLE SIZE = 6>  
        <option value="" disabled >Files:</option>
        <?php foreach ($res as $filename): ?>
            <?php if (($filename == ".") || ($filename == "..")) continue; ?>
            <option value = <?= $filename; ?>><?= $filename; ?></option>
        <?php endforeach; ?>
        </select>
        <input type = "submit" name = "view" value = "View">
        <input type = "submit" name = "delete" value = "Delete">
    </form>

    <!-- FILE UPLOAD -->
    <form enctype="multipart/form-data" action="uploader.php" method="POST">
	<p>
		<input type="hidden" name="MAX_FILE_SIZE" value="20000000" />
		<label for="uploadfile_input">Choose a file to upload:</label> <input name="uploadedfile" type="file" id="uploadfile_input" />
		<input type="submit" name="upload" value="Upload File" />
	</p>
    </form>

    <!-- File Sharing -->
    <h4>FILE SHARE</h4>
    <form action="sharer.php" method="post">
    <!-- Single label for Front End Purposes --> 
    <label>Select a file to share: &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Choose a Destination User:</label><br>    
        <!-- Selection box populated with filenames of user's uploads. -->
        <!--Select a file to share:-->
            <select class='nextto' name = "share_what" MULTIPLE SIZE = 6>
            <option value="" disabled >Files:</option>
                <?php foreach ($res as $filename): ?>
                    <!-- exclude non-files -->
                    <?php if (($filename == ".") || ($filename == "..")) continue; ?>
                    <option value = <?= $filename; ?>><?= $filename; ?></option>
                <?php endforeach; ?>
            </select>
        <!-- Selection box populated with all possible destination users. -->
        <!--Choose a Destination User:-->
            <select class='nextto' name = "share_to" MULTIPLE SIZE = 6>  
            <?php foreach (scandir('/srv/uploads') as $filename): ?>
                <!-- exclude non-users and self-->
                <?php if (($filename == ".") || ($filename == "..") || ($filename == $_SESSION['username'])) continue; ?>
                <option value = <?= $filename; ?>><?= $filename; ?></option>
            <?php endforeach; ?>
            </select>
        <input type="submit" name="share" value="Share">
    </form>
    
    <!-- handle logouts -->
    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
	<p>
		<input type="submit" name = "logout" value="Logout" />
	</p>
    </form>
</body>
</html>