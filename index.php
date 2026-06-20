<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shorten URL System</title>

    <!-- CSS File -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Shorten URL System</h1>

            <p class="subtitle">
                Convert long messy URLs into short and clean links instantly.
            </p>

            <form action="shorten.php" method="POST">

                <input
                    type="text"
                    name="long_url"
                    placeholder="Paste your long URL here..."
                    required
                >

                <button type="submit">
                    Shorten URL
                </button>

            </form>

        </div>

    </div>

</body>

</html>