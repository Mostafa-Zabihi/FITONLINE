<?php
session_start();
// Sicherheits-Check: Nur Admins dürfen hierher
if (!isset($_SESSION['user_id']) || $_SESSION['rolle'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/Database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $query = "INSERT INTO kurse (kursname, trainer, uhrzeit, wochentag, max_teilnehmer) 
              VALUES (:name, :trainer, :zeit, :tag, :max)";
    
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':name'    => $_POST['kursname'],
        ':trainer' => $_POST['trainer'],
        ':zeit'    => $_POST['uhrzeit'],
        ':tag'     => $_POST['wochentag'],
        ':max'     => $_POST['max_teilnehmer']
    ]);
    $msg = "Kurs erfolgreich angelegt!";
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Admin-Panel - FitOnline</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav><a href="dashboard.php">Dashboard</a> | <strong>Admin-Backend</strong> | <a href="logout.php">Abmelden</a></nav>
    <main class="login-container">
        <h1>Neuen Kurs anlegen</h1>
        <?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>
        <form method="POST">
            <input type="text" name="kursname" placeholder="Kursname (z.B. Zumba)" required>
            <input type="text" name="trainer" placeholder="Trainer Name" required>
            <input type="time" name="uhrzeit" required>
            <select name="wochentag" required>
                <option value="Montag">Montag</option>
                <option value="Dienstag">Dienstag</option>
                <option value="Mittwoch">Mittwoch</option>
                <option value="Donnerstag">Donnerstag</option>
                <option value="Freitag">Freitag</option>
            </select>
            <input type="number" name="max_teilnehmer" placeholder="Max. Teilnehmer" required>
            <button type="submit" style="background-color: #007bff;">Kurs speichern</button>
        </form>
    </main>
</body>
</html>