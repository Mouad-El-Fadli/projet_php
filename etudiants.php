<?php
session_start();
if (isset($_SESSION['email']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'etudiant') {
        include 'db.php';
        $email = $_SESSION['email'];

        // Récupérer les informations de l'étudiant
        $query = mysqli_query($conn, "SELECT * FROM etudiants WHERE email='$email'");
        if ($query && mysqli_num_rows($query) > 0) {
            $etudiant = mysqli_fetch_assoc($query);

            // Récupérer la filière de l'étudiant
            $query_1 = mysqli_query($conn, "SELECT * FROM filieres WHERE id_filiere='" . $etudiant['id_filiere'] . "'");
            $filiere = mysqli_fetch_assoc($query_1);

            // Récupérer les matières de la filière
            $query_2 = mysqli_query($conn, "SELECT * FROM matieres WHERE id_filiere='" . $etudiant['id_filiere'] . "'");
            $matieres = mysqli_fetch_all($query_2, MYSQLI_ASSOC);

            // Récupérer les évaluations de l'étudiant
            $query_3 = mysqli_query($conn, "SELECT * FROM evaluations WHERE id_etudiant='" . $etudiant['id_etudiant'] . "'");
            $evaluations = mysqli_fetch_all($query_3, MYSQLI_ASSOC);
        } else {
            die("Étudiant non trouvé.");
        }
    } else {
        header("Location: index.php?error=Accès refusé");
        exit();
    }
} else {
    header("Location: index.php?error=Vous devez vous connecter d'abord");
    exit();
}

// Gestion de la déconnexion
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: indax.php?message=Vous êtes déconnecté avec succès");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations Étudiant</title>
    <style>
        :root {
            --navy: #001f3f;
            --light-gray: #f0f0f0;
            --white: #ffffff;
            --hover-blue: #0056b3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--light-gray);
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .title {
            text-align: center;
            color: var(--white);
            font-size: 22px;
            background-color: var(--navy);
            border-radius: 0 0 10px 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        .container {
            background-color: var(--white);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 600px;
        }

        h1, h2 {
            color: var(--navy);
            text-align: center;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            background-color: var(--light-gray);
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: var(--navy);
            color: white;
            text-align: center;
            padding: 20px 0;
            font-size: 14px;
        }

        .moy {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: var(--navy);
            margin-top: 20px;
        }

        .flag {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: var(--navy);
            margin-top: 20px;  
        }

        button {
            cursor: pointer;
            font-weight: bold;
            font-size: 20px;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
        }

        .logout-button {
            background-color: #dc3545;
            color: white;
        }

        .logout-button:hover {
            background-color: #c82333;
        }

        .download-button {
            background-color: #28a745;
            color: white;
        }

        .download-button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="title">Informations Étudiant</div>
    <div class="content">
        <div class="container">
            <h1>Bienvenue, <?php echo htmlspecialchars($etudiant['nom']) . " " . htmlspecialchars($etudiant['prenom']); ?></h1>
            <p><strong>Filière :</strong> <?php echo htmlspecialchars($filiere['nom_filiere']); ?></p>

            <h2>Matières :</h2>
            <ul>
                <?php foreach ($matieres as $matiere): ?>
                    <li><?php echo htmlspecialchars($matiere['nom_matiere']); ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Évaluations :</h2>
            <ul>
                <?php foreach ($evaluations as $evaluation): ?>
                    <li>Matière ID <?php echo htmlspecialchars($evaluation['id_matiere']); ?> : <?php echo htmlspecialchars($evaluation['note']); ?> (Date : <?php echo htmlspecialchars($evaluation['date_evaluation']); ?>)</li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <p class="moy">
        <?php 
        $s = 0;
        $count = 0;
        foreach ($evaluations as $evaluation): 
            $s += $evaluation['note'];
            $count++;
        endforeach;  
        ?>
        <legend>Moyenne</legend>
        <li class="moy"><?php
        $moyenne = $count > 0 ? $s / $count : 0;
        echo number_format($moyenne, 2);
        ?></li>
        <?php 
if ($moyenne >= 12) {
    echo '<p class="flag" style="color: green;">valide</p>';
} else {
    echo '<p class="flag" style="color: red;">non valide</p>';
}
?>
    </p>
    <div style="display: flex; justify-content: center; align-items: center; height: 100px; margin-top: 20px;">
        <form method="post">
            <button type="submit" name="logout" class="logout-button">Déconnexion</button>
        </form>
    </div>
    <div style="display: flex; justify-content: center; align-items: center; height: 100px; margin-top: 20px;">
        <form method="post" action="telecharger_attestation.php">
            <button type="submit" name="download_attestation" class="download-button">Télécharger Attestation</button>
        </form>
    </div>
    <?php  ?> 
    <footer>
        &copy; 2025 Gestion Scolarité - Tous droits réservés
    </footer>
</body>
</html>