<?php
session_start();

$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $surname = trim($_POST["surname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($name === "") $errors[] = "Introduceți numele.";
    if ($surname === "") $errors[] = "Introduceți prenumele.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalid.";
    if (!preg_match('/^(\+373|0)[0-9]{8}$/', $phone)) $errors[] = "Număr de telefon invalid.";
    if (strlen($password) < 6) $errors[] = "Parola trebuie să aibă minimum 6 caractere.";
    if ($password !== $confirm_password) $errors[] = "Parolele nu coincid.";

    $file = __DIR__ . "/data/users.json";

    if (!file_exists($file)) {
        file_put_contents($file, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    $users = json_decode(file_get_contents($file), true);
    if (!is_array($users)) {
        $users = [];
    }

    foreach ($users as $user) {
        if (strtolower($user["email"]) === strtolower($email)) {
            $errors[] = "Există deja un cont cu acest email.";
            break;
        }
    }

    if (empty($errors)) {
        $newUser = [
            "id" => time(),
            "name" => $name,
            "surname" => $surname,
            "email" => $email,
            "phone" => $phone,
            "password" => password_hash($password, PASSWORD_DEFAULT),
            "registered_at" => date("d.m.Y H:i:s")
        ];

        $users[] = $newUser;
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $message = "Cont creat cu succes. Acum te poți autentifica.";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ronell - Înregistrare</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card auth-card--wide">
            <div class="auth-left">
                <div class="auth-illustration">
                    <h1>Ronell</h1>
                    <p>Crează-ți contul și intră în universul cărților tale preferate.</p>
                </div>
            </div>

            <div class="auth-right">
                <h2>Înregistrare</h2>
                <p class="auth-subtitle">Completează datele pentru a crea un cont nou.</p>

                <?php if (!empty($message)): ?>
                    <div class="success-message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post" id="registerForm" novalidate>
                    <input type="text" name="name" id="name" placeholder="Nume" required>
                    <input type="text" name="surname" id="surname" placeholder="Prenume" required>
                    <input type="email" name="email" id="email" placeholder="Email" required>
                    <input type="text" name="phone" id="phone" placeholder="Telefon (+373XXXXXXXX sau 0XXXXXXXX)" required>
                    <input type="password" name="password" id="password" placeholder="Parolă" required>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirmă parola" required>

                    <button type="submit">Creează cont</button>
                </form>

                <p class="auth-switch">Ai deja cont? <a href="login.php">Autentifică-te</a></p>
            </div>
        </div>
    </div>

    <script src="js/validate.js"></script>
</body>
</html>