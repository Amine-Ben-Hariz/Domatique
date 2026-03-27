<?php
// Enable error reporting during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connexion à la base de données
$host = "127.0.0.1"; // ou "localhost"
$dbname = "cinema_db";
$username = "root"; // remplacez par votre nom d'utilisateur
$password = ""; // remplacez par votre mot de passe si nécessaire

try {
    // Tentative de connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $sujet = $_POST['subject'];
    $message = $_POST['message'];

    // Vérifier si tous les champs sont remplis
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        echo "<script>alert('Tous les champs sont obligatoires.'); window.location.href='contact.html';</script>";
        exit();  // Stop the script execution if data is missing
    }

    // Insérer les données dans la base de données
    $sql = "INSERT INTO contact (nom, email, sujet, message) VALUES (:nom, :email, :subject, :message)";
    $stmt = $pdo->prepare($sql);

    // Lier les paramètres
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':subject', $sujet);
    $stmt->bindParam(':message', $message);

    // Exécuter la requête
    try {
        if ($stmt->execute()) {
            echo "<script>alert('Votre message a été envoyé avec succès!'); window.location.href='contact.html';</script>";
        } else {
            echo "<script>alert('Une erreur est survenue lors de l\'envoi du message.'); window.location.href='contact.html';</script>";
        }
    } catch (PDOException $e) {
        // En cas d'erreur lors de l'exécution de la requête
        echo "<script>alert('Erreur lors de l\'envoi: " . $e->getMessage() . "'); window.location.href='contact.html';</script>";
    }
}
?>
