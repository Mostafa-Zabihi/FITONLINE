<?php
session_start();

// Falls der User schon eingeloggt ist, direkt zum Dashboard schicken
if (isset($_SESSION['user_id'])) {
    header("Location: views/dashboard.php");
    exit();
}

require_once 'config/Database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Eingaben reinigen
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $password = $_POST['password'];

    // Login-Versuch
    $login_data = $user->login($email, $password);

    if ($login_data) {
        // Session-Variablen setzen
        $_SESSION['user_id'] = $login_data['id'];
        $_SESSION['rolle'] = $login_data['rolle'];
        $_SESSION['name'] = $login_data['vorname'];

        // Zum Dashboard weiterleiten
        header("Location: views/dashboard.php");
        exit();
    } else {
        $error = "E-Mail oder Passwort ist falsch!";
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitOnline - Portal Login</title>
    <style>
        /* Modernes Fitness-Design & Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');

        :root {
            --accent: #ff002e; /* Das aggressive Fitness-Rot */
            --bg: #0a0a0a;
            --card: rgba(255, 255, 255, 0.05); /* Halbtransparent */
            --text: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            /* Hintergrundbild mit dunklem Overlay für bessere Lesbarkeit */
            background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.9)), 
                              url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1470&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: var(--text);
        }

        /* Zentriertes Login-Fenster */
        .login-card {
            background: var(--card);
            backdrop-filter: blur(15px); /* Schicker Unschärfe-Effekt */
            padding: 50px;
            border-radius: 4px;
            border: 1px solid rgba(255,255,255,0.1);
            width: 100%;
            max-width: 380px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h1 {
            font-size: 2.8rem;
            font-weight: 900;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: -2px;
        }

        h1 span {
            color: var(--accent);
        }

        p.subtitle {
            color: #ccc;
            margin-bottom: 40px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Eingabefelder */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 2px;
            color: white;
            font-size: 1rem;
            box-sizing: border-box; /* Wichtig für korrekte Breite */
            outline: none;
            transition: 0.3s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--accent);
            background: rgba(255,255,255,0.12);
        }

        /* Der Anmelden-Button */
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 2px;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
            letter-spacing: 1px;
        }

        .btn-submit:hover {
            filter: brightness(1.2);
            box-shadow: 0 0 15px rgba(255, 0, 46, 0.4);
        }

        /* Fehlermeldung */
        .error-message {
            background: rgba(255, 0, 46, 0.1);
            color: var(--accent);
            padding: 10px;
            border-radius: 2px;
            margin-bottom: 25px;
            font-weight: bold;
            font-size: 0.9rem;
            border: 1px solid var(--accent);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h1>FIT<span>ONLINE</span></h1>
        <p class="subtitle">Mitglieder-Portal Login</p>
        
        <?php if($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Deine E-Mail Adresse" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Dein Passwort" required>
            </div>
            <button type="submit" class="btn-submit">Jetzt Anmelden</button>
        </form>
    </div>

</body>
</html>