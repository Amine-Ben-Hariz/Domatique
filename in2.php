<?php
// Connexion à la base de données
$host = 'localhost';
$db = 'cinema_db';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM films");
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZoZa Tunis City</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-warning">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">ZoZa Aflem</a>
        </div>
    </nav>

    <main class="container my-5">
        <h2 class="text-center mb-4">Films à l'affiche</h2>
        <div class="row g-4">
            <?php foreach ($movies as $movie): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="<?= htmlspecialchars($movie['img']) ?>" class="card-img-top" alt="<?= htmlspecialchars($movie['title']) ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= htmlspecialchars($movie['title']) ?></h5>
                        <p class="card-text">Genre: <?= htmlspecialchars($movie['genre']) ?> | Durée: <?= htmlspecialchars($movie['duration']) ?></p>
                        <a href="reservation.php?movie_id=<?= $movie['id'] ?>" class="btn btn-warning w-100">Réserver</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <p>© 2024 ZoZa Tunis City - Tous droits réservés.</p>
    </footer>
</body>
</html>
