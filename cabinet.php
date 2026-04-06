<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ronell - Cabinet personal</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body class="cabinet-body">
    <div class="cabinet-layout">
        <aside class="sidebar">
            <div class="sidebar-logo">RONELL</div>
            <nav class="sidebar-nav">
                <a href="#" class="active">Profil</a>
                <a href="#">Comenzile mele</a>
                <a href="#">Favorite</a>
                <a href="#">Setări cont</a>
                <a href="logout.php">Ieșire</a>
            </nav>
        </aside>

        <main class="cabinet-main">
            <header class="cabinet-header">
                <h1>Cabinet personal</h1>
            </header>

            <section class="profile-card">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user["name"], 0, 1)); ?>
                </div>

                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($user["name"] . " " . $user["surname"]); ?></h2>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user["email"]); ?></p>
                    <p><strong>Telefon:</strong> <?php echo htmlspecialchars($user["phone"]); ?></p>
                    <p><strong>Data înregistrării:</strong> <?php echo htmlspecialchars($user["registered_at"]); ?></p>
                </div>
            </section>

            <section class="dashboard-cards">
                <div class="dashboard-box">
                    <h3>Comenzile mele</h3>
                    <p>Nu există comenzi momentan.</p>
                </div>

                <div class="dashboard-box">
                    <h3>Favorite</h3>
                    <p>Nu ai adăugat încă cărți la favorite.</p>
                </div>

                <div class="dashboard-box">
                    <h3>Setări cont</h3>
                    <p>Îți poți administra datele personale.</p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>