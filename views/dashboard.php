<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitOnline - Mitgliederportal</title>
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
            background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.9)), 
                              url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1470&auto=format&fit=crop');
            background-size: cover;
            background-attachment: fixed;
            color: var(--text);
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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

        .logo { font-size: 1.8rem; font-weight: 900; letter-spacing: -1px; text-transform: uppercase; }
        .logo span { color: var(--accent); }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .nav-links a:hover { color: var(--accent); }

        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 10%;
        }

        .promo-tag {
            background: var(--accent);
            color: white;
            padding: 5px 15px;
            font-weight: bold;
            font-size: 0.8rem;
            display: inline-block;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        h1 { font-size: 4rem; margin: 0; text-transform: uppercase; line-height: 0.9; }
        h1 span { color: var(--accent); }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .card {
            background: var(--card);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 2px;
            transition: 0.3s;
        }

        .card:hover { border-color: var(--accent); transform: translateY(-5px); }

        .btn-main {
            background: var(--accent);
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            font-weight: bold;
            display: inline-block;
            margin-top: 25px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .footer-line { border-top: 1px solid rgba(255,255,255,0.1); padding: 20px; text-align: center; font-size: 0.8rem; color: #666; }
    </style>
</head>
<body>

<nav>
    <div class="logo">FIT<span>ONLINE</span></div>
    <div class="nav-links">
        <a href="kurse.php">Kurse</a>
        <?php if($_SESSION['rolle'] === 'Admin'): ?>
            <a href="admin.php" style="color: #ffc107;">Admin-Panel</a>
        <?php endif; ?>
        <a href="logout.php">Abmelden</a>
    </div>
</nav>

<div class="hero">
    <div class="promo-tag">PowerFit GmbH - Portal</div>
    <h1>DEIN TRAINING.<br><span>DEIN ERFOLG.</span></h1>
    
    <div class="dashboard-grid">
        <div class="card">
            <h3>MEINE BUCHUNGEN</h3>
            <p style="color: #aaa;">Hallo <?php echo htmlspecialchars($_SESSION['name']); ?>, aktuell hast du keine Kurse gebucht.</p>
            <a href="kurse.php" class="btn-main">Kurs wählen</a>
        </div>

        <?php if($_SESSION['rolle'] === 'Admin'): ?>
        <div class="card" style="border-left: 4px solid #ffc107;">
            <h3 style="color: #ffc107;">ADMINISTRATION</h3>
            <p>Verwalte das Kursangebot der PowerFit GmbH.</p>
            <a href="admin.php" class="btn-main" style="background: #ffc107; color: black;">System öffnen</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="footer-line">
    &copy; 2026 FitOnline Mitgliederportal | Auftraggeber: PowerFit GmbH
</div>

</body>
</html>