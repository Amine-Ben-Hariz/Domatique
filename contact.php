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
$username = 'root';
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Details des Reclamations', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Nom', 1, 0, 'C');
$pdf->Cell(60, 10, 'Sujet', 1, 0, 'C');
$pdf->Cell(90, 10, 'Message', 1, 1, 'C');

// Récupérer les réclamations
$queryReclamations = $pdo->query("SELECT nom, sujet, message FROM contact");
while ($reclamation = $queryReclamations->fetch(PDO::FETCH_ASSOC)) {
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(40, 10, $reclamation['nom'], 1, 0, 'C');
    $pdf->Cell(60, 10, $reclamation['sujet'], 1, 0, 'C');
    $pdf->Cell(90, 10, $reclamation['message'], 1, 1, 'C');
}

// Générer le fichier PDF

$pdf->Output();
?>