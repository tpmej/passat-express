<?php
// Start sesji.
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PassatExpress</title>
</head>
<body>
    <header>
        PassatExpress — Dashboard

        <?php
        if ($_SESSION['super'] == 1) {
            echo '<a href="./admin-panel.php">AdminPanel</a>';
        }
        ?>

        <a href="./logowanie.php">Wyloguj: <?php echo htmlspecialchars($_SESSION['login'], ENT_QUOTES, 'UTF-8'); ?></a>
    </header>
    <?php
    echo "ID:    " . $_SESSION['id'] . "<br>";
    echo "login: " . $_SESSION['login'] . "<br>";
    echo "super: " . $_SESSION['super'] . "<br>";
    ?>
</body>
</html>