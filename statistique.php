<?php
require_once 'FPDF-master/fpdf.php';

// Initialiser le PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre principal
$pdf->Cell(0, 10, 'Statistiques des Reservations et Reclamations', 0, 1, 'C');
$pdf->Ln(10);

// Connexion à la base de données
$host = "localhost";
$dbname = "cinema_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// ** Section Réservations **
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Statistiques des Reservations', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetFont('Arial', '', 12);

// Obtenir le nombre total de réservations
$queryTotalReservations = $pdo->query("SELECT COUNT(*) AS total_reservations FROM reservation");
$totalReservations = $queryTotalReservations->fetch(PDO::FETCH_ASSOC)['total_reservations'];

// Obtenir le nombre total de places réservées (colonne corrigée)
$queryTotalPlaces = $pdo->query("SELECT SUM(numéro_pla) AS total_places FROM reservation");
$totalPlaces = $queryTotalPlaces->fetch(PDO::FETCH_ASSOC)['total_places'];

// Ajouter les statistiques dans un tableau
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(90, 10, 'Statistique', 1, 0, 'C');
$pdf->Cell(90, 10, 'Valeur', 1, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(90, 10, 'Nombre total de reservations', 1, 0, 'C');
$pdf->Cell(90, 10, $totalReservations, 1, 1, 'C');

$pdf->Cell(90, 10, 'Nombre total de places reserves', 1, 0, 'C');
$pdf->Cell(90, 10, $totalPlaces, 1, 1, 'C');

// ** Section Réclamations **
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Statistiques des Reclamations', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetFont('Arial', '', 12);

// Obtenir le nombre total de réclamations
$queryTotalReclamations = $pdo->query("SELECT COUNT(*) AS total_reclamations FROM contact");
$totalReclamations = $queryTotalReclamations->fetch(PDO::FETCH_ASSOC)['total_reclamations'];

// Ajouter la statistique dans un tableau
$pdf->Cell(90, 10, 'Nombre total de reclamations', 1, 0, 'C');
$pdf->Cell(90, 10, $totalReclamations, 1, 1, 'C');


$pdf->Output();
?>
