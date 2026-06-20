<?php

include 'config.php';
include 'includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $longURL = trim($_POST['long_url']);

    // Validate URL

    if (!filter_var($longURL, FILTER_VALIDATE_URL)) {

        echo "
        <h2>Invalid URL!</h2>
        <a href='index.php'>Go Back</a>
        ";

        exit();
    }

    // Generate Short Code

    $shortCode = generateShortCode();

    // Insert Data Into Database

    $sql = "INSERT INTO urls (long_url, short_code)
            VALUES ('$longURL', '$shortCode')";

    if (mysqli_query($conn, $sql)) {

        $shortURL = "http://localhost/Shorten-URL-System/" . $shortCode;

        echo "

        <!DOCTYPE html>

        <html lang='en'>

        <head>

            <meta charset='UTF-8'>

            <meta name='viewport' content='width=device-width, initial-scale=1.0'>

            <title>Short URL Generated</title>

            <link rel='stylesheet' href='style.css'>

            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>

        </head>

        <body>

            <div class='container'>

                <div class='card'>

                    <h1>Short URL Generated!</h1>

                    <p class='subtitle'>
                        Your shortened URL is ready.
                    </p>

                    <input
                        type='text'
                        value='$shortURL'
                        id='shortURL'
                        readonly
                    >

                    <button onclick='copyURL()'>
                        Copy URL
                    </button>

                    <br><br>

                    <a
                        href='index.php'
                        style='color:white; text-decoration:none;'
                    >
                        Shorten Another URL
                    </a>

                </div>

            </div>

            <script src='script.js'></script>

        </body>

        </html>

        ";
    }
}

?>