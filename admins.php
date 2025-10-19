<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=Accès refusé");
    exit();
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: ./indax.php");
    exit();
}
?>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $id_etudiant = mysqli_real_escape_string($conn, $_POST['id_etudiant']);
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check_query = mysqli_query($conn, "SELECT * FROM etudiants WHERE id_etudiant='$id_etudiant'");
    if ($check_query && mysqli_num_rows($check_query) > 0) {
        echo "<p class='error'>Un étudiant avec cet ID existe déjà.</p>";
    } else {
        $insert_query = mysqli_query($conn, "INSERT INTO etudiants (id_etudiant, nom, prenom, email) 
                                             VALUES ('$id_etudiant', '$nom', '$prenom', '$email')");
        if ($insert_query) {
            echo "<p class='success'>Étudiant ajouté avec succès.</p>";
        } else {
            echo "<p class='error'>Erreur lors de l'ajout de l'étudiant.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes - Administrateur</title>
    <style>
        table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

table th {
    background-color: #007bff;
    color: white;
}

table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }

        header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        h1, h2 {
            color: #007bff;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        form {
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        form legend {
            font-size: 1.2em;
            margin-bottom: 10px;
            color: #333;
        }

        form input, form button {
            display: block;
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        form button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        .success {
            color: green;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }

        .info {
            color: blue;
            text-align: center;
        }

        .logout-button {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-align: center;
            font-size: 20px;
            width: 200px;
            height: 50px;
        }

        .logout-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <header>
        <h1>Gestion des Notes - Administrateur</h1>
    </header>
    <div class="container">
        <?php
        $email = mysqli_real_escape_string($conn, $_SESSION['email']);
        $query = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
        if ($query && mysqli_num_rows($query) > 0) {
            $admin = mysqli_fetch_assoc($query);
            echo "<h2>Bienvenue, " . htmlspecialchars($admin['nom']) . " " . htmlspecialchars($admin['prenom']) . "</h2>";
            echo "<p>Email : " . htmlspecialchars($admin['email']) . "</p>";
        } else {
            echo "<p class='error'>Administrateur non trouvé.</p>";
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
            $id_etudiant = mysqli_real_escape_string($conn, $_POST['id_etudiant']);
            $id_matiere = mysqli_real_escape_string($conn, $_POST['id_matiere']);
            $note = mysqli_real_escape_string($conn, $_POST['note']);
            $date_evaluation = mysqli_real_escape_string($conn, $_POST['date_evaluation']);

            $insert_query = mysqli_query($conn, "INSERT INTO evaluations (id_etudiant, id_matiere, note, date_evaluation) 
                                                 VALUES ('$id_etudiant', '$id_matiere', '$note', '$date_evaluation')");
            if ($insert_query) {
                echo "<p class='success'>Note ajoutée avec succès.</p>";
            } else {
                echo "<p class='error'>Erreur lors de l'ajout de la note.</p>";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_note'])) {
            $id_evaluation = mysqli_real_escape_string($conn, $_POST['id_evaluation']);
            $note = mysqli_real_escape_string($conn, $_POST['note']);

            $update_query = mysqli_query($conn, "UPDATE evaluations SET note='$note' WHERE id_evaluation='$id_evaluation'");
            if ($update_query) {
                echo "<p class='success'>Note modifiée avec succès.</p>";
            } else {
                echo "<p class='error'>Erreur lors de la modification de la note.</p>";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_note'])) {
            $id_evaluation = mysqli_real_escape_string($conn, $_POST['id_evaluation']);

            $delete_query = mysqli_query($conn, "DELETE FROM evaluations WHERE id_evaluation='$id_evaluation'");
            if ($delete_query) {
                echo "<p class='success'>Note supprimée avec succès.</p>";
            } else {
                echo "<p class='error'>Erreur lors de la suppression de la note.</p>";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_average_subject'])) {
            $id_matiere = mysqli_real_escape_string($conn, $_POST['id_matiere']);

            $average_query = mysqli_query($conn, "SELECT AVG(note) AS moyenne FROM evaluations WHERE id_matiere='$id_matiere'");
            if ($average_query && mysqli_num_rows($average_query) > 0) {
                $result = mysqli_fetch_assoc($average_query);
                echo "<p class='info'>Moyenne pour la matière $id_matiere : " . number_format($result['moyenne'], 2) . "</p>";
            } else {
                echo "<p class='error'>Erreur lors du calcul de la moyenne.</p>";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_average_student'])) {
            $id_etudiant = mysqli_real_escape_string($conn, $_POST['id_etudiant']);

            $average_query = mysqli_query($conn, "SELECT AVG(note) AS moyenne FROM evaluations WHERE id_etudiant='$id_etudiant'");
            if ($average_query && mysqli_num_rows($average_query) > 0) {
                $result = mysqli_fetch_assoc($average_query);
                echo "<p class='info'>Moyenne pour l'étudiant $id_etudiant : " . number_format($result['moyenne'], 2) . "</p>";
            } else {
                echo "<p class='error'>Erreur lors du calcul de la moyenne.</p>";
            }
        }
        ?>

        <h2>Ajouter un nouvel étudiant</h2>
<form method="post">
    <input type="text" name="id_etudiant" placeholder="ID Étudiant" required>
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="text" name="prenom" placeholder="Prénom" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit" name="add_student">Ajouter</button>
</form>

        <h2>Ajouter une note</h2>
        <form method="post">
            <input type="text" name="id_etudiant" placeholder="ID Étudiant" required>
            <input type="text" name="id_matiere" placeholder="ID Matière" required>
            <input type="text" name="note" placeholder="Note" required>
            <input type="date" name="date_evaluation" required>
            <button type="submit" name="add_note">Ajouter</button>
        </form>

        <h2>Modifier une note</h2>
        <form method="post">
            <input type="text" name="id_evaluation" placeholder="ID Évaluation" required>
            <input type="text" name="note" placeholder="Nouvelle Note" required>
            <button type="submit" name="update_note">Modifier</button>
        </form>

        <h2>Supprimer une note</h2>
        <form method="post">
            <input type="text" name="id_evaluation" placeholder="ID Évaluation" required>
            <button type="submit" name="delete_note">Supprimer</button>
        </form>

        <h2>Calculer la moyenne par matière</h2>
        <form method="post">
            <input type="text" name="id_matiere" placeholder="ID Matière" required>
            <button type="submit" name="calculate_average_subject">Calculer</button>
        </form>

        <h2>Calculer la moyenne par étudiant</h2>
        <form method="post">
            <input type="text" name="id_etudiant" placeholder="ID Étudiant" required>
            <button type="submit" name="calculate_average_student">Calculer</button>
        </form>
    </div>
    <div style="text-align: center; margin-top: 20px;">
        <form method="post">
            <button type="submit" name="logout" class="logout-button">Déconnexion</button>
        </form>
    </div>
</body>
</html>
<?php
$ranking_query = mysqli_query($conn, "
    SELECT e.id_etudiant, et.nom, et.prenom, AVG(e.note) AS moyenne
    FROM evaluations e
    JOIN etudiants et ON e.id_etudiant = et.id_etudiant
    GROUP BY e.id_etudiant
    ORDER BY moyenne DESC
    LIMIT 10
");

if ($ranking_query && mysqli_num_rows($ranking_query) > 0) {
    echo "<h2>Classement des Étudiants</h2>";
    echo "<table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>ID Étudiant</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Moyenne</th>
                    <th>situation</th>
                </tr>
            </thead>
            <tbody>";
    $rank = 1;
    while ($row = mysqli_fetch_assoc($ranking_query)) {
        echo "<tr>
                <td>" . $rank++ . "</td>
                <td>" . htmlspecialchars($row['id_etudiant']) . "</td>
                <td>" . htmlspecialchars($row['nom']) . "</td>
                <td>" . htmlspecialchars($row['prenom']) . "</td>
                <td>" . number_format($row['moyenne'], 2) . "</td>
                <td>" . number_format($row['moyenne'], 2) . "</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p class='info'>Aucun étudiant trouvé pour le classement.</p>";
}
?>
