<?php
session_start();

// Alle Sitzungsvariablen löschen
$_SESSION = array();

// Die Sitzung zerstören
session_destroy();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abmeldung - FitOnline</title>
    <meta http-equiv="refresh" content="3;url=../index.php">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            color: white;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .logout-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 50px;
            border-radius: 2px;
            border: 1px solid rgba(255,255,255,0.1);
            border-top: 5px solid #ff002e; /* Das rote Fitness-Element */
        }

        h1 { font-weight: 900; text-transform: uppercase; margin-bottom: 20px; }
        h1 span { color: #ff002e; }
        
        .loader {
            border: 3px solid rgba(255,255,255,0.1);
            border-top: 3px solid #ff002e;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        a { color: #888; text-decoration: none; font-size: 0.8rem; }
        a:hover { color: white; }
    </style>
</head>
<body>
    <div class="logout-box">
        <h1>FIT<span>ONLINE</span></h1>
        <p>Du wirst sicher abgemeldet...</p>
        <div class="loader"></div>
        <p style="font-size: 0.9rem; color: #ccc;">Bis zum nächsten Training!</p>
        <br>
        <a href="../index.php">Sofort zum Login</a>
    </div>
</body>
</html>