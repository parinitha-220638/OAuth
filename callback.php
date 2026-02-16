
<?php
require_once 'config.php';

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    $google_service = new Google_Service_Oauth2($client);
    $data = $google_service->userinfo->get();
    echo "<pre>";
print_r($data);
exit();


    $_SESSION['user'] = [
        'name' => $data->name,
        'email' => $data->email,
        'picture' => $data->picture
    ];

    header("Location: callback.php");
    exit();
}

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Callback Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<img src="logo.png" class="logo-img">


    <h2>Welcome, <?= $user['name']; ?> 👋</h2>


<p>Email: <?php echo $user['email']; ?></p>

  <h3>Request a Callback</h3>
    <form>
        <input type="text" placeholder="Enter your phone number" required>
        <button type="submit">Request Callback</button>
    </form>

    <br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
