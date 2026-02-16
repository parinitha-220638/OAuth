
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

if (isset($_SESSION['user'])) {
    header("Location: callback.php");
    exit();
}

$login_url = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Support</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<img src="logo.png" class="logo-img">


    <h1>Customer Support Portal</h1>
    <p>Please login to request a callback.</p>

    <a class="google-btn" href="<?php echo $login_url; ?>">
        Login with Google
    </a>
</div>

</body>
</html>

