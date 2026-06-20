<?php

include 'config.php';

if (isset($_GET['code'])) {

    $shortCode = $_GET['code'];

    // Find Original URL

    $sql = "SELECT * FROM urls
            WHERE short_code = '$shortCode'";

    $result = mysqli_query($conn, $sql);

    // If URL Exists

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $longURL = $row['long_url'];

        // Increase Click Counter

        $update = "UPDATE urls
                   SET clicks = clicks + 1
                   WHERE short_code = '$shortCode'";

        mysqli_query($conn, $update);

        // Redirect User

        header("Location: " . $longURL);

        exit();
    }

    else {

        echo "
        <h2>URL Not Found!</h2>
        <a href='index.php'>Go Back</a>
        ";
    }
}

?>