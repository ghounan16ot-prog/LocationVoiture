<?php
if (isset($_POST["gestion"])) {
    header("Location: gestionDeVoiture.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – Location de voiture</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .sidebar { min-width: 200px; background: #343a40; color: #fff; }
        .sidebar a { color: #ccc; text-decoration: none; }
        .sidebar a:hover { color: #fff; }
        .content { padding: 20px; }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar d-flex flex-column p-3">
        <h4>othmane cars</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="voiture/gestionDeVoiture.php" class="nav-link">Tableau de bord</a></li>
            <li><a href="voiture/gestionDeVoiture.php" class="nav-link">Gestion de voitures</a></li>
            <li><a href="voiture/gestionDeVoiture.php" class="nav-link">Réservations</a></li>
            <li><a href="#" class="nav-link">Utilisateurs</a></li>
            <li><a href="#" class="nav-link">Maintenance</a></li>
        </ul>
    </nav>
    <div class="content flex-grow-1">
        <h2>Tableau de bord</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Voitures disponibles</h5>
                        <p class="card-text" id="availableCount">12</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Réservations actives</h5>
                        <p class="card-text" id="activeBookings">5</p>
                    </div>
                </div>
            </div>
        </div>
        <h3>Liste des voitures</h3>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Marque</th><th>Modèle</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <tr><td>1</td><td>Toyota</td><td>Corolla</td><td>Disponible</td><td><button class="btn btn-sm btn-secondary">éditer</button></td></tr>
            <tr><td>2</td><td>Renault</td><td>Clio</td><td>Louée</td><td><button class="btn btn-sm btn-secondary">éditer</button></td></tr>
            </tbody>
        </table>
    </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
