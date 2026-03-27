<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cinema_db";

// Créer la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

// Initialiser la variable de recherche
$search = "";

// Vérifier si un terme de recherche est envoyé via le formulaire
if (isset($_POST['search']) && !empty($_POST['search'])) {
    $search = $_POST['search'];
}

// Récupérer les données de la table "contact" avec recherche si applicable
if ($search) {
    // Recherche par nom ou email
    $sql = "SELECT * FROM contact WHERE nom LIKE ? OR email LIKE ?";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
} else {
    // Récupérer toutes les données si pas de recherche
    $sql = "SELECT * FROM contact";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des contacts</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="stylee.css" />
    <link rel="stylesheet" href="style_login.css" />
    <style>
        .table {
            margin: 0 auto; /* Centrer le tableau horizontalement */
        }

       
    </style>
</head>
<body style="background-image: url(body.jpg);">
<div class="col-md-4">
            <div  class="card-body text-center">
            <link rel="stylesheet" href="style login .css" />
            <a style="text-decoration: none;" href="index.html"><img style="width: 40px; height: 40px; " src="logo.png" alt="" > </a>
              <a style="margin-left: 1300px; margin-top: 39px;text-decoration: none;color:white" href="admin.php"><b><button class="login-button" style="width:150px;background-color:orange;">les Réservations</button></b></a>
            </div>
      </div>
    <br><br><br><br><br><br>

    <div style="width: 900px;margin-left: 300px;" class="container my-5">
        <div class="row">
            <div class="col-md-offset-1 col-md-10">
                <div class="panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div style="margin-left: 250px;" class="col-sm-6 col-xs-12">
                                <h4 class="title">Gestionnaire des <span>Messages</span></h4><br>
                            </div>
                            <div class="col-sm-6 col-xs-12 text-right">
                                <div class="btn_group">
                                    <!-- Formulaire de recherche -->
                                    <form style="margin-left: 310px;"  method="POST" action="">
                                        <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Rechercher par nom ou e-mail">
                                        <button type="submit" class="btn btn-default" title="Rechercher"><i class="fa fa-search"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Sujet</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Vérifier si des résultats sont retournés
                                if ($result->num_rows > 0) {
                                    $index = 1;
                                    // Afficher chaque ligne de données dans le tableau
                                    while($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                                <td>" . $index++ . "</td>
                                                <td>" . htmlspecialchars($row["nom"]) . "</td>
                                                <td>" . htmlspecialchars($row["email"]) . "</td>
                                                <td>" . htmlspecialchars($row["sujet"]) . "</td>
                                                <td>" . htmlspecialchars($row["message"]) . "</td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5'>Aucun contact trouvé</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-sm-6 col-xs-6"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Fermer la connexion à la base de données
    $conn->close();
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
