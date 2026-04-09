<?php
session_start();
require_once '../config/Database.php';
require_once '../models/Kurs.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $kurs = new Kurs($db);
    
    $kursId = $_GET['id'];
    $userId = $_SESSION['user_id'];

    if ($kurs->istKursVerfuegbar($kursId)) {
        $query = "INSERT INTO buchungen (mitglied_id, kurs_id, status) VALUES (:m_id, :k_id, 'gebucht')";
        $stmt = $db->prepare($query);
        $stmt->execute(['m_id' => $userId, 'k_id' => $kursId]);
        header("Location: dashboard.php?erfolg=1");
    } else {
        echo "Leider ist dieser Kurs bereits voll belegt!";
        echo "<br><a href='kurse.php'>Zurück zur Übersicht</a>";
    }
}
?>