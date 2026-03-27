<?php
// setup_database.php - Exécutez ce fichier dans votre navigateur pour restaurer la base de données.

$host = '127.0.0.1';
$username = 'root';
$password = '';

echo "<h2>Restauration de la base de données Cinéma</h2>";

try {
    // Connexion à MySQL sans spécifier de base de données
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connexion au serveur MySQL réussie.<br>";

    // 1. Créer la base de données
    $sql_db = "CREATE DATABASE IF NOT EXISTS `cinema_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;";
    $pdo->exec($sql_db);
    echo "Base de données `cinema_db` créée ou déjà existante.<br>";

    // 2. Sélectionner la base de données
    $pdo->exec("USE `cinema_db`;");

    // 3. Créer la table `contact`
    $sql_contact = "
    CREATE TABLE IF NOT EXISTS `contact` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nom` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL,
        `sujet` varchar(255) NOT NULL,
        `message` text NOT NULL,
        `date_envoi` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql_contact);
    echo "Table `contact` créée.<br>";

    // 4. Créer la table `reservation`
    $sql_reservation = "
    CREATE TABLE IF NOT EXISTS `reservation` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `numéro` varchar(20) NOT NULL COMMENT 'Carte d''identité',
        `Nom` varchar(100) NOT NULL,
        `Prénom` varchar(100) NOT NULL,
        `numéro_tel` varchar(20) NOT NULL,
        `numéro_pla` int(11) NOT NULL,
        `film_nom` varchar(255) NOT NULL,
        `date_reservation` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `numéro` (`numéro`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $pdo->exec($sql_reservation);
    echo "Table `reservation` créée.<br>";

    echo "<br><b style='color:green;'>Restauration terminée avec succès ! Vous pouvez maintenant supprimer ce fichier.</b>";
    echo "<br><a href='index.html'>Retourner à l'accueil</a>";

} catch (PDOException $e) {
    die("<br><b style='color:red;'>Erreur :</b> " . $e->getMessage());
}
?>
