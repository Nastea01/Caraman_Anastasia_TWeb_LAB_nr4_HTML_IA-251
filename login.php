<?php
session_start();

$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $file = __DIR__ . "/data/users.json";

    if (!file_exists($file)) {
        $errors[] = "Nu există utilizatori înregistrați.";
    } else {
        $users = json_decode(file_get_contents($file), true);
        if (!is_array($users)) {
            $users = [];
        }

        $foundUser = null;

        foreach ($users as $user) {
            if (strtolower($user["email"]) === strtolower($email)) {
                $foundUser = $user;
                break;
            }
        }

        if (!$foundUser) {
            $errors[] = "Emailul nu a fost găsit.";
        } elseif (!password_verify($password, $foundUser["password"])) {
            $errors[] = "Parola este incorectă.";
        } else {
            $_SESSION["user"] = [
                "id" => $foundUser["id"],
                "name" => $foundUser["name"],
                "surname" => $foundUser["surname"],
                "email" => $foundUser["email"],
                "phone" => $foundUser["phone"],
                "registered_at" => $foundUser["registered_at"]
            ];

            header("Location: cabinet.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ronell - Autentificare</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-left">
                <div class="auth-illustration">
                    <h1>Ronell</h1>
                    <p>Bine ai revenit în librăria ta online preferată.</p>
                </div>
            </div>

            <div class="auth-right">
                <h2>Autentificare</h2>
                <p class="auth-subtitle">Intră în contul tău.</p>

                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post" id="loginForm" novalidate>
                    <input type="email" name="email" id="login_email" placeholder="Email" required>
                    <input type="password" name="password" id="login_password" placeholder="Parolă" required>
                    <button type="submit">Sign in</button>
                </form>

                <p class="auth-switch">Nu ai cont? <a href="register.php">Înregistrează-te</a></p>
            </div>
        </div>
    </div>

    <script src="js/validate.js"></script>
</body>
</html>