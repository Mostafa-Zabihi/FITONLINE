<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }

require_once '../config/Database.php';
require_once '../models/Kurs.php';

$database = new Database();
$db = $database->getConnection();
$kurs = new Kurs($db);
$stmt = $kurs->leseAlle();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitOnline - Kursangebot</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');

        :root {
            --accent: #ff002e; 
            --bg: #0a0a0a;
            --card: rgba(255, 255, 255, 0.05);
            --text: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            background-image: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.95)), 
                              url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=1470&auto=format&fit=crop');
            background-size: cover;
            background-attachment: fixed;
            color: var(--text);
            margin: 0;
        }

        nav {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .logo { font-size: 1.8rem; font-weight: 900; letter-spacing: -1px; text-transform: uppercase; text-decoration: none; color: white; }
        .logo span { color: var(--accent); }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .container {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
        }

        h1 { font-size: 3rem; text-transform: uppercase; margin-bottom: 40px; border-left: 8px solid var(--accent); padding-left: 20px; }

        /* Modernes Tabellen-Design */
        .table-container {
            background: var(--card);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 4px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: var(--accent);
            border-bottom: 2px solid var(--accent);
        }

        td {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 1rem;
        }

        tr:hover { background: rgba(255, 255, 255, 0.03); }

        .btn-buchen {
            background: var(--accent);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.8rem;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-buchen:hover {
            background: white;
            color: black;
            transform: scale(1.05);
        }

        .footer {
            text-align: center;
            padding: 40px;
            color: #555;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<nav>
    <a href="dashboard.php" class="logo">FIT<span>ONLINE</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Abmelden</a>
    </div>
</nav>

<div class="container">
    <h1>Kursangebot</h1>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kurs</th>
                    <th>Trainer</th>
                    <th>Tag</th>
                    <th>Zeit</th>
                    <th>Aktion</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['kursname']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['trainer']); ?></td>
                    <td><?php echo htmlspecialchars($row['wochentag']); ?></td>
                    <td><?php echo htmlspecialchars($row['uhrzeit']); ?> Uhr</td>
                    <td>
                        <a href="buchung_verarbeiten.php?id=<?php echo $row['id']; ?>" class="btn-buchen">Buchen</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="footer">
    PowerFit GmbH - Training