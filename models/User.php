<?php
class User {
    private $conn;
    private $table_name = "mitglieder";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $passwort) {
        // SQL-Abfrage mit PDO-Platzhaltern für E-Mail UND Passwort
        $query = "SELECT id, vorname, rolle FROM " . $this->table_name . " 
                  WHERE email = :email AND passwort = :passwort LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        
        // Bindung der Parameter zur Sicherheit gegen SQL-Injection
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':passwort', $passwort); 
        
        $stmt->execute();

        // Wenn ein Datensatz gefunden wurde, sind die Zugangsdaten korrekt
        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        }
        
        return false;
    }
}
?>