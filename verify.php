<?php
// verify.php - Page mobile de vérification de ticket
$host = 'localhost';
$dbname = 'cinema_db';
$username = 'root';
$password = '';

$valid = false;
$reservation = null;
$poster = 'logo.png';

$film_images = [
    'BOLICE' => 'boulice.jpg',
    'سوبر تونسي' => 'st.jpg',
    'Viana 2' => 'viana.jpg',
    'Gladiator 2' => 'gladiator.png',
    'La Reine des Neiges' => 'neige.jpg',
    'دشرة' => 'dachra.jpg',
    'Lonely' => 'lonely.png',
    'Floran' => 'floran.jpg',
    'Italie, mon amour' => 'italy.jpg',
    'Divergente' => 'divergentee.jpg',
    'Ramsis Paris' => 'RPP.jpeg',
    'Science-fiction' => 'sc.jpg',
    'Oppenheimer' => 'oppenheimerr.jpg',
    'Spider-Man' => 'spiderman.png',
    'JOKER' => 'joker.jpg',
    'Tout Sauf Toi' => 'tout_sauf_toi.webp',
    'L\'Empire' => 'l_empire.webp',
    'Pauvres Créatures' => 'pc.jpg'
];

if (isset($_GET['cin'])) {
    $cin = $_GET['cin'];
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $sql = "SELECT * FROM reservation WHERE numéro = :numero LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':numero', $cin);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $valid = true;
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            $film = $reservation['film_nom'];
            if(isset($film_images[$film])) {
                $poster = $film_images[$film];
            }
        }
    } catch (PDOException $e) {
        $error = "Erreur système";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Ticket - Domatique</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
    <style>
        body {
            background-color: #090a0c;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .valid-card {
            background: #1c1d24;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5), 0 0 40px rgba(245, 197, 24, 0.2);
            border: 1px solid rgba(245, 197, 24, 0.3);
            max-width: 400px;
            width: 100%;
        }
        .invalid-card {
            background: #1c1d24;
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            border: 1px solid rgba(255, 50, 50, 0.3);
            box-shadow: 0 10px 30px rgba(255, 50, 50, 0.1);
        }
        .poster-container {
            width: 100%;
            height: 250px;
            overflow: hidden;
            position: relative;
        }
        .poster-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
        }
        .poster-overlay {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 100px;
            background: linear-gradient(to top, #1c1d24, transparent);
        }
        .ticket-info {
            padding: 20px 25px 30px;
        }
        .valid-badge {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 0.85rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            box-shadow: 0 0 15px rgba(25, 135, 84, 0.4);
        }
        .details-grid {
            margin-top: 20px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            border-top: 1px dashed rgba(255,255,255,0.1);
            padding-top: 20px;
        }
        .detail-item p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        .detail-item h6 {
            margin: 0;
            color: white;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <?php if ($valid && $reservation): ?>
        <div class="valid-card fade-in">
            <div class="poster-container">
                <img src="<?php echo htmlspecialchars($poster); ?>" alt="Poster du Film">
                <div class="poster-overlay"></div>
            </div>
            
            <div class="ticket-info">
                <div class="text-center">
                    <div class="valid-badge">✓ TICKET VALIDE</div>
                    <h2 class="text-gold fw-bold mb-1"><?php echo htmlspecialchars($reservation['film_nom']); ?></h2>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <p>Nom Complet</p>
                        <h6><?php echo htmlspecialchars($reservation['Nom'] . ' ' . $reservation['Prénom']); ?></h6>
                    </div>
                    
                    <div class="detail-item">
                        <p>Carte d'identité (CIN)</p>
                        <h6><?php echo htmlspecialchars($reservation['numéro']); ?></h6>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div class="detail-item">
                            <p>Téléphone</p>
                            <h6><?php echo htmlspecialchars($reservation['numéro_tel']); ?></h6>
                        </div>
                        <div class="detail-item text-end">
                            <p>Places</p>
                            <h6 class="text-gold fs-4 fw-bold"><?php echo htmlspecialchars($reservation['numéro_pla']); ?></h6>
                        </div>
                    </div>
                    
                    <div class="detail-item mt-2 text-center">
                        <p style="font-size: 0.7rem;">Réservé le: <?php echo htmlspecialchars($reservation['date_reservation']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="invalid-card fade-in text-center">
            <div style="font-size: 4rem; color: #ff4444; margin-bottom: 20px;">✕</div>
            <h3 class="text-white mb-3">Ticket Invalide</h3>
            <p class="text-muted">Aucune réservation ne correspond à cette carte d'identité ou le ticket a expiré.</p>
            <a href="index.html" class="btn btn-outline-light mt-3 rounded-pill px-4">Retour à l'accueil</a>
        </div>
    <?php endif; ?>

</body>
</html>
