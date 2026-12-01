<?php

$n = isset($_COOKIE['login_count'])
    ? (int) $_COOKIE['login_count'] + 1
    : 1;

setcookie(
    'login_count',
    $n,
    time() + (30 * 24 * 60 * 60),
    '/'
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Counter Login</title>
</head>
<body>

<h2>Counter Login</h2>

<p>
    Anda sudah login sebanyak
    <?= $n ?> kali.
</p>

</body>
</html>