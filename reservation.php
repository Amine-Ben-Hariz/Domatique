<?php
require_once('tcpdf/tcpdf.php');

// ─── DATABASE ────────────────────────────────────────────────────────────────
$host = 'localhost';
$dbname = 'cinema_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// ─── HELPERS ─────────────────────────────────────────────────────────────────

function filledRoundedRect(TCPDF $pdf, $x, $y, $w, $h, $r, $fillR, $fillG, $fillB) {
    $pdf->SetFillColor($fillR, $fillG, $fillB);
    $pdf->RoundedRect($x, $y, $w, $h, $r, '1111', 'F');
}

function drawBadge(TCPDF $pdf, $x, $y, $w, $h, $label,
    $bgR, $bgG, $bgB, $txtR, $txtG, $txtB, $fontSize = 6) {
    $pdf->SetFillColor($bgR, $bgG, $bgB);
    $pdf->SetDrawColor($bgR, $bgG, $bgB);
    $pdf->RoundedRect($x, $y, $w, $h, 1.5, '1111', 'F');
    $pdf->SetTextColor($txtR, $txtG, $txtB);
    $pdf->SetFont('dejavusans', 'B', $fontSize);
    $pdf->SetXY($x, $y + ($h / 2) - 2.2);
    $pdf->Cell($w, 4.5, $label, 0, 0, 'C');
}

function drawInfoField(TCPDF $pdf, $x, $y, $w, $label, $value, $valueFont = '') {
    $pdf->SetTextColor(100, 100, 110);
    $pdf->SetFont('dejavusans', '', 5.5);
    $pdf->SetXY($x, $y);
    $pdf->Cell($w, 4, mb_strtoupper($label, 'UTF-8'), 0, 0, 'L');
    $pdf->SetTextColor(220, 217, 210);
    $pdf->SetFont('dejavusans', $valueFont === 'mono' ? '' : 'B', $valueFont === 'mono' ? 7.5 : 9);
    $pdf->SetXY($x, $y + 4.5);
    $pdf->Cell($w, 5, $value, 0, 0, 'L');
}

// ─── POST HANDLER ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom        = htmlspecialchars($_POST['nom']        ?? '');
    $prenom     = htmlspecialchars($_POST['prenom']     ?? '');
    $numero     = htmlspecialchars($_POST['numero']     ?? '');
    $numero_tel = htmlspecialchars($_POST['numero_tel'] ?? '');
    $numero_pla = htmlspecialchars($_POST['numero_pla'] ?? '');
    $film       = htmlspecialchars($_POST['nomf']       ?? '');

    // ── Validation ─────────────────────────────────────────────────────────
    if (empty($nom) || empty($prenom) || empty($numero) ||
        empty($numero_tel) || empty($numero_pla) || empty($film)) {
        die("Veuillez remplir tous les champs.");
    }
    if (!preg_match('/^\d{8}$/', $numero_tel)) {
        die("Le numéro de téléphone doit contenir exactement 8 chiffres.");
    }
    if (!preg_match('/^\d{8}$/', $numero)) {
        die("Numéro d'identité non valide.");
    }
    if (!filter_var($numero_pla, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]])) {
        die("Erreur : Le numéro de place doit être entre 1 et 10.");
    }

    // ── Vérifications BDD ──────────────────────────────────────────────────
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservation WHERE numéro = :numero");
    $stmt->execute([':numero' => $numero]);
    if ($stmt->fetchColumn() > 0) {
        die("Désolé, ce numéro de carte d'identité a déjà réservé une place.");
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservation WHERE numéro_pla = :numero_pla AND film_nom = :film_nom");
    $stmt->execute([':numero_pla' => $numero_pla, ':film_nom' => $film]);
    if ($stmt->fetchColumn() > 0) {
        die("Désolé, cette place est déjà réservée pour ce film. Veuillez choisir une autre place.");
    }

    // ── Insert ─────────────────────────────────────────────────────────────
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO reservation (numéro, Nom, numéro_tel, Prénom, numéro_pla, film_nom)
             VALUES (:numero, :nom, :numero_tel, :prenom, :numero_pla, :nomf)"
        );
        $stmt->execute([
            ':numero'     => $numero,
            ':nom'        => $nom,
            ':numero_tel' => $numero_tel,
            ':prenom'     => $prenom,
            ':numero_pla' => $numero_pla,
            ':nomf'       => $film,
        ]);
    } catch (PDOException $e) {
        die("Désolé, une erreur est survenue. Veuillez réessayer.");
    }

    // ── Poster & méta film ─────────────────────────────────────────────────
    $film_data = [
        'BOLICE'              => ['img' => 'boulice.jpg',       'genre' => 'COMÉDIE',           'rating' => 'PG'],
        'سوبر تونسي'          => ['img' => 'st.jpg',            'genre' => 'ACTION',             'rating' => 'PG'],
        'Viana 2'             => ['img' => 'viana.jpg',         'genre' => 'DRAME',              'rating' => '12+'],
        'Gladiator 2'         => ['img' => 'gladiator.png',     'genre' => 'ACTION · ÉPIQUE',    'rating' => '16+'],
        'La Reine des Neiges' => ['img' => 'neige.jpg',         'genre' => 'ANIMATION',          'rating' => 'PG'],
        'دشرة'                => ['img' => 'dachra.jpg',        'genre' => 'HORREUR',            'rating' => '16+'],
        'Lonely'              => ['img' => 'lonely.png',        'genre' => 'DRAME',              'rating' => '12+'],
        'Floran'              => ['img' => 'floran.jpg',        'genre' => 'ANIMATION',          'rating' => 'PG'],
        'Italie, mon amour'   => ['img' => 'italy.jpg',         'genre' => 'ROMANCE',            'rating' => 'PG'],
        'Divergente'          => ['img' => 'divergentee.jpg',   'genre' => 'SCI-FI · ACTION',   'rating' => '12+'],
        'Ramsis Paris'        => ['img' => 'RPP.jpeg',          'genre' => 'COMÉDIE',            'rating' => 'PG'],
        'Science-fiction'     => ['img' => 'sc.jpg',            'genre' => 'SCI-FI',             'rating' => '12+'],
        'Oppenheimer'         => ['img' => 'oppenheimerr.jpg',  'genre' => 'DRAME · BIOPIC',     'rating' => '12+'],
        'Spider-Man'          => ['img' => 'spiderman.png',     'genre' => 'ACTION · SUPER-HÉROS','rating' => 'PG'],
        'JOKER'               => ['img' => 'joker.jpg',         'genre' => 'DRAME · THRILLER',   'rating' => '16+'],
        'Tout Sauf Toi'       => ['img' => 'tout_sauf_toi.webp','genre' => 'ROMANCE',            'rating' => 'PG'],
        "L'Empire"            => ['img' => 'l_empire.webp',     'genre' => 'THRILLER',           'rating' => '12+'],
        'Pauvres Créatures'   => ['img' => 'pc.jpg',            'genre' => 'DRAME',              'rating' => '16+'],
    ];

    $meta        = $film_data[$film] ?? ['img' => 'logo.png', 'genre' => 'CINÉMA', 'rating' => 'PG'];
    $poster_file = $meta['img'];
    $genre       = $meta['genre'];
    $rating      = $meta['rating'];

    $ticket_id = 'TK-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

    $protocol   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $serverHost = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    $qr_data    = $protocol . '://' . $serverHost . '/verify.php?cin=' . urlencode($numero);

    // ══════════════════════════════════════════════════════════════════════
    //  GÉNÉRATION DU PDF — TICKET VERTICAL (PORTRAIT)
    // ══════════════════════════════════════════════════════════════════════

    if (ob_get_length()) ob_end_clean();

    // ── Palette ───────────────────────────────────────────────────────────
    define('BG_R',   10);  define('BG_G',   10);  define('BG_B',   15);
    define('BODY_R', 18);  define('BODY_G', 18);  define('BODY_B', 30);
    define('STUB_R', 12);  define('STUB_G', 12);  define('STUB_B', 22);
    define('GOLD_R', 201); define('GOLD_G', 168); define('GOLD_B', 76);
    define('TXT_R',  240); define('TXT_G',  237); define('TXT_B',  230);
    define('MUT_R',  100); define('MUT_G',  100); define('MUT_B',  110);
    define('WHT_R',  255); define('WHT_G',  255); define('WHT_B',  255);

    // ── Dimensions (portrait) ─────────────────────────────────────────────
    //  Largeur  = 95 mm
    //  Hauteur  = 210 mm
    //
    //  ┌────────────────────────┐  ← y=0
    //  │   POSTER               │  70 mm
    //  ├────────────────────────┤  ← y=70
    //  │   CORPS (infos)        │  107 mm
    //  ├ ─ ─ ─ PERFORATION ─ ─ ┤  ← y=177  (3 mm)
    //  │   STUB QR              │  30 mm
    //  └────────────────────────┘  ← y=210

    $W = 95;
    $H = 210;

    $posterH = 70;     // zone affiche
    $bodyY   = $posterH;
    $bodyH   = 107;    // zone corps
    $perfoY  = $bodyY + $bodyH;   // y=177
    $perfoH  = 3;
    $stubY   = $perfoY + $perfoH; // y=180
    $stubH   = $H - $stubY;       // 30 mm

    $pad = 7; // padding horizontal intérieur

    // ── Création du PDF ────────────────────────────────────────────────────
    $pdf = new TCPDF('P', 'mm', [$W, $H]);
    $pdf->SetCreator('Domatique Cinéma');
    $pdf->SetAuthor('Domatique');
    $pdf->SetTitle('Ticket — ' . $film);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(0, 0, 0);
    $pdf->SetAutoPageBreak(false, 0);
    $pdf->AddPage();

    // ══════════════════════════════════════════════════════════════════════
    //  1. FOND GLOBAL
    // ══════════════════════════════════════════════════════════════════════
    $pdf->SetFillColor(BG_R, BG_G, BG_B);
    $pdf->Rect(0, 0, $W, $H, 'F');

    // ══════════════════════════════════════════════════════════════════════
    //  2. ZONE POSTER (haut)
    // ══════════════════════════════════════════════════════════════════════
    $pdf->SetFillColor(20, 20, 38);
    $pdf->Rect(0, 0, $W, $posterH, 'F');

    if (file_exists($poster_file)) {
        try {
            @$pdf->Image(
                $poster_file,
                0, 0,
                $W, $posterH,
                '', '', '', true,
                300, '',
                false, false,
                0,
                false,
                false, true
            );
        } catch (Exception $e) { /* fallback silencieux */ }
    }

    // Dégradé bas de l'affiche (overlay sombre pour lisibilité)
    // Simulé par un rectangle semi-opaque en bas de la zone poster
    $overlayH = 22;
    $pdf->SetFillColor(18, 18, 30);
    // On utilise SetAlpha si dispo (TCPDF >= 6.x)
    if (method_exists($pdf, 'SetAlpha')) {
        $pdf->SetAlpha(0.72);
    }
    $pdf->Rect(0, $posterH - $overlayH, $W, $overlayH, 'F');
    if (method_exists($pdf, 'SetAlpha')) {
        $pdf->SetAlpha(1);
    }

    // Badge rating (coin haut gauche)
    drawBadge($pdf, 3, 3, 12, 5.5, $rating,
        GOLD_R, GOLD_G, GOLD_B,
        BODY_R, BODY_G, BODY_B,
        6.5);

    // Nom du film en bas de l'affiche (sur l'overlay)
    $film_display = mb_strtoupper($film, 'UTF-8');
    $film_short   = (mb_strlen($film_display) > 20)
        ? mb_substr($film_display, 0, 18, 'UTF-8') . '…'
        : $film_display;
    $pdf->SetTextColor(TXT_R, TXT_G, TXT_B);
    $pdf->SetFont('dejavusans', 'B', 16);
    $pdf->SetXY($pad, $posterH - $overlayH + 2);
    $pdf->Cell($W - $pad * 2, 10, $film_short, 0, 0, 'L');

    // Genre
    $pdf->SetTextColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetFont('dejavusans', '', 6);
    $pdf->SetXY($pad, $posterH - $overlayH + 12);
    $pdf->Cell($W - $pad * 2, 5, $genre . '  ·  ' . date('Y'), 0, 0, 'L');

    // ══════════════════════════════════════════════════════════════════════
    //  3. CORPS PRINCIPAL
    // ══════════════════════════════════════════════════════════════════════
    $pdf->SetFillColor(BODY_R, BODY_G, BODY_B);
    $pdf->Rect(0, $bodyY, $W, $bodyH, 'F');

    // Arcs décoratifs dorés (coin bas-droit du corps)
    $pdf->SetDrawColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetLineWidth(0.15);
    $pdf->Ellipse($W + 2, $bodyY + $bodyH - 2, 28, 28, 0, 0, 360, 'D');
    $pdf->Ellipse($W + 2, $bodyY + $bodyH - 2, 18, 18, 0, 0, 360, 'D');

    // ── Nom cinéma ────────────────────────────────────────────────────────
    $pdf->SetTextColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetFont('dejavusans', 'B', 5.5);
    $pdf->SetXY($pad, $bodyY + 8);
    $pdf->Cell($W - $pad * 2, 5, 'DOMATIQUE CINÉMA', 0, 0, 'C');

    // ── Divider haut ──────────────────────────────────────────────────────
    $pdf->SetDrawColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetLineWidth(0.2);
    $pdf->Line($pad, $bodyY + 14, $W - $pad, $bodyY + 14);

    // ── Numéro de place (centré, grand) ───────────────────────────────────
    $bubbleW = 36;
    $bubbleH = 36;
    $bubbleX = ($W - $bubbleW) / 2;
    $bubbleY2 = $bodyY + 19;

    $pdf->SetFillColor(25, 22, 10);
    $pdf->SetDrawColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetLineWidth(0.5);
    $pdf->RoundedRect($bubbleX, $bubbleY2, $bubbleW, $bubbleH, 4, '1111', 'DF');

    $pdf->SetTextColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetFont('dejavusans', 'B', 6);
    $pdf->SetXY($bubbleX, $bubbleY2 + 4);
    $pdf->Cell($bubbleW, 5, 'PLACE', 0, 0, 'C');

    $pdf->SetFont('dejavusans', 'B', 24);
    $pdf->SetXY($bubbleX, $bubbleY2 + 11);
    $pdf->Cell($bubbleW, 18, str_pad($numero_pla, 2, '0', STR_PAD_LEFT), 0, 0, 'C');

    // ── Divider milieu ────────────────────────────────────────────────────
    $midDivY = $bodyY + 62;
    $pdf->SetDrawColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetLineWidth(0.2);
    $pdf->Line($pad, $midDivY, $W - $pad, $midDivY);

    // ── Infos client (2 colonnes) ─────────────────────────────────────────
    $col1X = $pad;
    $col2X = $W / 2 + 2;
    $colW  = $W / 2 - $pad - 2;
    $row1Y = $midDivY + 5;
    $row2Y = $row1Y + 14;

    drawInfoField($pdf, $col1X, $row1Y, $colW, 'Prénom & Nom', $prenom . ' ' . $nom);
    drawInfoField($pdf, $col2X, $row1Y, $colW, 'CIN', $numero, 'mono');
    drawInfoField($pdf, $col1X, $row2Y, $colW, 'Téléphone', $numero_tel, 'mono');
    drawInfoField($pdf, $col2X, $row2Y, $colW, 'Film', mb_strtoupper($film, 'UTF-8'));

    // ── ID ticket (bas du corps) ───────────────────────────────────────────
    $pdf->SetTextColor(60, 60, 70);
    $pdf->SetFont('dejavusans', '', 4.5);
    $pdf->SetXY(0, $perfoY - 7);
    $pdf->Cell($W, 5, '#' . $ticket_id, 0, 0, 'C');

    // ══════════════════════════════════════════════════════════════════════
    //  4. PERFORATION (ligne horizontale pointillée + encoches latérales)
    // ══════════════════════════════════════════════════════════════════════
    $pdf->SetFillColor(BG_R, BG_G, BG_B);
    $pdf->Rect(0, $perfoY, $W, $perfoH, 'F');

    // Encoches gauche et droite
    $pdf->SetFillColor(BG_R, BG_G, BG_B);
    $pdf->Circle(0, $perfoY + $perfoH / 2, 4, 0, 360, 'F');
    $pdf->Circle($W, $perfoY + $perfoH / 2, 4, 0, 360, 'F');

    // Ligne dorée au centre de la perforation
    $pdf->SetDrawColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetLineWidth(0.3);
    $pdf->Line(5, $perfoY + $perfoH / 2, $W - 5, $perfoY + $perfoH / 2);

    // ══════════════════════════════════════════════════════════════════════
    //  5. STUB QR (bas)
    // ══════════════════════════════════════════════════════════════════════
    $pdf->SetFillColor(STUB_R, STUB_G, STUB_B);
    $pdf->Rect(0, $stubY, $W, $stubH, 'F');

    // QR code centré dans le stub
    $qrSize  = 22;
    $qrX     = ($W / 2) - ($qrSize / 2) - 20;  // décalé à gauche pour laisser place au texte
    $qrY     = $stubY + ($stubH - $qrSize) / 2;

    // Cadre blanc QR
    $pdf->SetFillColor(WHT_R, WHT_G, WHT_B);
    $pdf->RoundedRect($qrX - 1, $qrY - 1, $qrSize + 2, $qrSize + 2, 1.5, '1111', 'F');

    $qrStyle = [
        'border'  => 0,
        'padding' => 0.5,
        'fgcolor' => [0, 0, 0],
        'bgcolor' => [255, 255, 255],
    ];
    $pdf->write2DBarcode(
        $qr_data, 'QRCODE,H',
        $qrX, $qrY,
        $qrSize, $qrSize,
        $qrStyle, 'N'
    );

    // Texte à droite du QR
    $txtX = $qrX + $qrSize + 5;
    $txtW = $W - $txtX - $pad;

    $pdf->SetTextColor(GOLD_R, GOLD_G, GOLD_B);
    $pdf->SetFont('dejavusans', 'B', 6.5);
    $pdf->SetXY($txtX, $qrY + 3);
    $pdf->Cell($txtW, 5, 'SCANNEZ', 0, 0, 'L');

    $pdf->SetTextColor(MUT_R, MUT_G, MUT_B);
    $pdf->SetFont('dejavusans', '', 5.5);
    $pdf->SetXY($txtX, $qrY + 9);
    $pdf->Cell($txtW, 5, 'pour valider', 0, 0, 'L');
    $pdf->SetXY($txtX, $qrY + 14);
    $pdf->Cell($txtW, 5, 'votre billet', 0, 0, 'L');

    // ── Sortie ─────────────────────────────────────────────────────────────
    $pdf->Output('ticket_domatique.pdf', 'I');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Réservation — Domatique Cinéma</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: #0a0a0f;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'DM Sans', sans-serif;
    padding: 40px 20px;
  }

  .container {
    width: 100%;
    max-width: 480px;
  }

  .brand {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 11px;
    letter-spacing: 6px;
    color: #c9a84c;
    text-align: center;
    margin-bottom: 32px;
    opacity: 0.7;
  }

  h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 36px;
    color: #f0ede6;
    letter-spacing: 1px;
    text-align: center;
    margin-bottom: 8px;
  }

  .subtitle {
    text-align: center;
    font-size: 13px;
    color: rgba(240,237,230,0.3);
    font-weight: 300;
    margin-bottom: 40px;
  }

  .form-card {
    background: #12121e;
    border: 1px solid rgba(201,168,76,0.12);
    border-radius: 20px;
    padding: 32px;
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .field {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .field label {
    font-size: 10px;
    letter-spacing: 2.5px;
    color: rgba(201,168,76,0.6);
    font-weight: 600;
    text-transform: uppercase;
  }

  .field input,
  .field select {
    background: rgba(10,10,15,0.8);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 10px;
    padding: 12px 16px;
    color: #f0ede6;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 300;
    outline: none;
    transition: border-color 0.2s;
    width: 100%;
  }

  .field input::placeholder { color: rgba(240,237,230,0.2); }

  .field input:focus,
  .field select:focus {
    border-color: rgba(201,168,76,0.5);
  }

  .field select option { background: #12121e; }

  .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

  .divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.1) 50%, transparent);
    margin: 4px 0;
  }

  .submit-btn {
    background: #c9a84c;
    color: #0a0a0f;
    border: none;
    border-radius: 12px;
    padding: 16px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s;
    margin-top: 4px;
  }

  .submit-btn:hover  { opacity: 0.88; }
  .submit-btn:active { transform: scale(0.98); }

  .footer-note {
    text-align: center;
    font-size: 11px;
    color: rgba(240,237,230,0.15);
    margin-top: 24px;
    font-weight: 300;
  }
</style>
</head>
<body>
<div class="container">

  <div class="brand">✦ DOMATIQUE CINÉMA ✦</div>
  <h1>Réservation</h1>
  <p class="subtitle">Réservez votre place et obtenez votre ticket instantanément.</p>

  <form class="form-card" method="POST" action="">

    <div class="row">
      <div class="field">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" placeholder="Ben Salah" required>
      </div>
      <div class="field">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" placeholder="Ahmed" required>
      </div>
    </div>

    <div class="row">
      <div class="field">
        <label for="numero">N° CIN</label>
        <input type="text" id="numero" name="numero" placeholder="12345678"
               maxlength="8" inputmode="numeric" required>
      </div>
      <div class="field">
        <label for="numero_tel">Téléphone</label>
        <input type="text" id="numero_tel" name="numero_tel" placeholder="22345678"
               maxlength="8" inputmode="numeric" required>
      </div>
    </div>

    <div class="divider"></div>

    <div class="field">
      <label for="nomf">Film</label>
      <select id="nomf" name="nomf" required>
        <option value="" disabled selected>Choisir un film…</option>
        <option>BOLICE</option>
        <option>سوبر تونسي</option>
        <option>Viana 2</option>
        <option>Gladiator 2</option>
        <option>La Reine des Neiges</option>
        <option>دشرة</option>
        <option>Lonely</option>
        <option>Floran</option>
        <option>Italie, mon amour</option>
        <option>Divergente</option>
        <option>Ramsis Paris</option>
        <option>Science-fiction</option>
        <option>Oppenheimer</option>
        <option>Spider-Man</option>
        <option>JOKER</option>
        <option>Tout Sauf Toi</option>
        <option>L'Empire</option>
        <option>Pauvres Créatures</option>
      </select>
    </div>

    <div class="field">
      <label for="numero_pla">Numéro de place (1 – 10)</label>
      <input type="number" id="numero_pla" name="numero_pla"
             min="1" max="10" placeholder="Ex : 7" required>
    </div>

    <button type="submit" class="submit-btn">
      Confirmer &amp; Télécharger le Ticket →
    </button>

  </form>

  <p class="footer-note">
    Un billet PDF sera généré automatiquement après confirmation.
  </p>

</div>
</body>
</html>