<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Location de véhicules</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #eef4fb, #dfe9f3);
            color: #1f2d3d;
        }

        .navbar {
            background: linear-gradient(135deg, #1f2d3d, #34495e);
            padding: 18px 24px;
            display: flex;
            justify-content: center;
            gap: 28px;
            flex-wrap: wrap;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .navbar a:hover {
            color: #2ecc71;
        }

        .page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 35px 20px 50px;
        }

        .hero {
            background: linear-gradient(135deg, #ffffff, #f7fbff);
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 12px 35px rgba(31, 45, 61, 0.10);
            display: grid;
            grid-template-columns: 1.4fr 0.9fr;
            gap: 30px;
            align-items: center;
            margin-bottom: 28px;
        }

        .hero h1 {
            margin: 0 0 12px;
            font-size: 34px;
            line-height: 1.2;
            color: #1f2d3d;
        }

        .hero p {
            margin: 0 0 14px;
            color: #5b6775;
            line-height: 1.6;
        }

        .hero-badge {
            display: inline-block;
            background: #e9f8ef;
            color: #1e9e52;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            box-shadow: 0 10px 20px rgba(39, 174, 96, 0.20);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(39, 174, 96, 0.28);
        }

        .btn-secondary {
            background: #edf2f7;
            color: #1f2d3d;
            border: 1px solid #d6dee8;
        }

        .btn-secondary:hover {
            background: #e4ebf3;
        }

        .hero-card {
            background: linear-gradient(135deg, #1f2d3d, #2f4358);
            color: white;
            border-radius: 18px;
            padding: 24px;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.05);
        }

        .hero-card .small {
            font-size: 13px;
            color: #cfe0ee;
            margin-bottom: 8px;
        }

        .hero-card h3 {
            margin: 0;
            font-size: 28px;
            line-height: 1.3;
        }

        .hero-card .mini-list {
            margin-top: 20px;
            display: grid;
            gap: 10px;
        }

        .mini-item {
            background: rgba(255,255,255,0.08);
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 28px rgba(31, 45, 61, 0.08);
        }

        .stat-title {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 800;
            color: #1f2d3d;
        }

        .stat-sub {
            margin-top: 8px;
            font-size: 13px;
            color: #7a8796;
        }

        .section-title {
            margin: 0 0 14px;
            font-size: 24px;
            color: #1f2d3d;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .quick-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 28px rgba(31, 45, 61, 0.08);
            transition: 0.2s ease;
        }

        .quick-card:hover {
            transform: translateY(-4px);
        }

        .quick-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 16px;
        }

        .quick-card h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .quick-card p {
            margin: 0 0 16px;
            color: #687585;
            line-height: 1.5;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .feature-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 28px rgba(31, 45, 61, 0.08);
        }

        .feature-card h4 {
            margin: 0 0 10px;
            font-size: 18px;
        }

        .feature-card p {
            margin: 0;
            color: #687585;
            line-height: 1.5;
        }

        .user-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .meta-pill {
            background: #f3f6fa;
            border: 1px solid #dbe3ec;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 13px;
            color: #425160;
        }

        @media (max-width: 950px) {
            .hero,
            .stats-grid,
            .quick-grid,
            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="home.php">Accueil</a>
        <a href="vehicules.php">Véhicules</a>
        <a href="reservations.php">Réservations</a>
        <a href="compte.php">Compte</a>
        <a href="logout.php">Déconnexion</a>
    </div>

    <div class="page">

        <section class="hero">
            <div>
                <div class="hero-badge">Espace client actif</div>
                <h1>Bienvenue <?= htmlspecialchars($_SESSION['prenom']) ?> <?= htmlspecialchars($_SESSION['nom']) ?></h1>
                <p>
                    Tu es connecté à ton espace de location. Gère tes réservations, consulte les véhicules disponibles
                    et retrouve rapidement toutes les informations utiles depuis ton tableau de bord.
                </p>

                <div class="user-meta">
                    <div class="meta-pill">Identifiant : <?= htmlspecialchars($_SESSION['username']) ?></div>
                    <div class="meta-pill">Email : <?= htmlspecialchars($_SESSION['email']) ?></div>
                </div>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="vehicules.php">Voir les véhicules</a>
                    <a class="btn btn-secondary" href="reservations.php">Mes réservations</a>
                </div>
            </div>

            <div class="hero-card">
                <div>
                    <div class="small">Tableau de bord</div>
                    <h3>Ton espace est prêt à rouler.</h3>
                </div>

                <div class="mini-list">
                    <div class="mini-item">✔ Réservation rapide en quelques clics</div>
                    <div class="mini-item">✔ Consultation simple de ton compte</div>
                    <div class="mini-item">✔ Accès direct à tes locations</div>
                </div>
            </div>
        </section>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Statut du compte</div>
                <div class="stat-value">Actif</div>
                <div class="stat-sub">Ton espace est disponible et prêt à l’emploi.</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Accès rapide</div>
                <div class="stat-value">3</div>
                <div class="stat-sub">Sections principales accessibles directement.</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Expérience</div>
                <div class="stat-value">Simple</div>
                <div class="stat-sub">Navigation claire, rapide, sans détour inutile.</div>
            </div>
        </section>

        <section>
            <h2 class="section-title">Accès rapide</h2>
            <div class="quick-grid">
                <div class="quick-card">
                    <div class="quick-icon">🚗</div>
                    <h3>Véhicules</h3>
                    <p>Consulte la liste des véhicules disponibles et réserve celui qui te convient.</p>
                    <a class="btn btn-primary" href="vehicules.php">Accéder</a>
                </div>

                <div class="quick-card">
                    <div class="quick-icon">📅</div>
                    <h3>Réservations</h3>
                    <p>Retrouve rapidement toutes tes réservations en cours ou déjà enregistrées.</p>
                    <a class="btn btn-primary" href="reservations.php">Voir</a>
                </div>

                <div class="quick-card">
                    <div class="quick-icon">👤</div>
                    <h3>Mon compte</h3>
                    <p>Consulte les informations de ton profil et garde un œil sur ton espace client.</p>
                    <a class="btn btn-primary" href="compte.php">Ouvrir</a>
                </div>
            </div>
        </section>

        <section>
            <h2 class="section-title">Pourquoi choisir notre service ?</h2>
            <div class="features">
                <div class="feature-card">
                    <h4>Réservation rapide</h4>
                    <p>Un parcours simple pour réserver un véhicule sans te perdre dans quinze écrans absurdes.</p>
                </div>

                <div class="feature-card">
                    <h4>Suivi clair</h4>
                    <p>Tu retrouves facilement tes réservations et tes informations importantes au même endroit.</p>
                </div>

                <div class="feature-card">
                    <h4>Espace personnel</h4>
                    <p>Ton compte centralise tout ce dont tu as besoin pour gérer tes locations efficacement.</p>
                </div>
            </div>
        </section>

    </div>

</body>
</html>
