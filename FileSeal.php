<?php
// Initialize variables to store results
$message = '';
$messageType = ''; // 'success', 'error', or 'info'
$calculatedHash = '';
$expectedHash = '';

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Check if a file was uploaded successfully and an expected hash was provided
    if (isset($_FILES['userFile']) && $_FILES['userFile']['error'] == UPLOAD_ERR_OK && isset($_POST['expectedHash']) && !empty($_POST['expectedHash'])) {
        
        // Get the temporary path of the uploaded file
        $filePath = $_FILES['userFile']['tmp_name'];
        
        // Get the hash provided by the user, and trim any whitespace
        $expectedHash = trim($_POST['expectedHash']);
        
        // Calculate the hash of the file using 'md5'.
        $calculatedHash = hash_file('md5', $filePath);
        
        // Compare the hashes (case-insensitive, as hashes are sometimes uppercase)
        if (strcasecmp($expectedHash, $calculatedHash) == 0) {
            $messageType = 'success';
            $message = 'Match! The file is authentic and has not been modified.';
        } else {
            $messageType = 'error';
            $message = 'Warning: No Match. The file may be a fake or has been modified.';
        }
        
    } else {
        // Handle errors, like missing file or missing hash
        $messageType = 'error';
        if (isset($_FILES['userFile']) && $_FILES['userFile']['error'] != UPLOAD_ERR_OK) {
            $message = 'Error uploading the file. Please try again.';
        } else {
            $message = 'Please upload a file and provide the expected hash to compare.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Integrity Checker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div id="centerDiv">
        <div id="Logo">
            <h1><img src="fileseal_logo.png" alt="FileSeal Logo" />FILESEAL</h1>
            <p>Verify if your file has been modified by comparing its MD5 hash.</p>
        </div>

        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" enctype="multipart/form-data">
            
            <div>
                <label for="userFile">Upload your file</label>
                <input type="file" name="userFile" id="userFile" required>
            </div>

            <div>
                <label for="expectedHash">Paste the official hash</label>
                <input type="text" name="expectedHash" id="expectedHash" required
                       placeholder="Paste the MD5 hash from the official website...">
            </div>

            <div>
                <button type="submit">
                    Check File
                </button>
            </div>
        </form>

        <?php if ($message): ?>
            <div>
                
                <h3>
                    <?php echo htmlspecialchars($message); ?>
                </h3>
                
                <?php if ($calculatedHash): ?>
                    <div>
                        <p>
                            <strong>Your File's Hash:</strong>
                            <span><?php echo htmlspecialchars($calculatedHash); ?></span>
                        </p>
                        <p>
                            <strong>Expected Hash:</strong>
                            <span><?php echo htmlspecialchars($expectedHash); ?></span>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>