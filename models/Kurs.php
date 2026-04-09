<?php
class Kurs {
    private $conn;
    private $table_name = "kurse";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Alle Kurse für die Übersicht laden
    public function leseAlle() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY wochentag, uhrzeit";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Die bereits besprochene Kapazitätsprüfung
    public function istKursVerfuegbar($kursId) {
        $query = "SELECT max_teilnehmer FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $kursId);
        $stmt->execute();
        $kurs = $stmt->fetch(PDO::FETCH_ASSOC);

        $queryCount = "SELECT COUNT(*) as anzahl FROM buchungen WHERE kurs_id = :id AND status = 'gebucht'";
        $stmtCount = $this->conn->prepare($queryCount);
        $stmtCount->bindParam(':id', $kursId);
        $stmtCount->execute();
        $buchung = $stmtCount->fetch(PDO::FETCH_ASSOC);

        return $buchung['anzahl'] < $kurs['max_teilnehmer'];
    }
}
?>