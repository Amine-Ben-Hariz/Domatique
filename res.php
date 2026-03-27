<?php
// Connexion à la base de données
$host = 'localhost';
$db = 'cinema_db';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;

    // Utiliser la colonne correcte movie_id
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE movie_id = :movie_id");
    $stmt->execute(['movie_id' => $movie_id]);

    $movie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$movie) {
        die("Film introuvable.");
    }
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - <?= htmlspecialchars($movie['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center">Réserver : <?= htmlspecialchars($movie['titre']) ?></h1>
        <p class="text-center">Genre: <?= htmlspecialchars($movie['genre']) ?> | Durée: <?= htmlspecialchars($movie['duration']) ?></p>

        <form action="confirm_reservation.php" method="POST" class="mt-4">
            <input type="hidden" name="movie_id" value="<?= htmlspecialchars($movie['movie_id']) ?>">
            
            <!-- Champs pour les informations utilisateur -->
            <div class="mb-3">
                <label for="name" class="form-label">Nom complet</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Numéro de téléphone</label>
                <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">Confirmer la réservation</button>
        </form>
    </div>
</body>
</html>
