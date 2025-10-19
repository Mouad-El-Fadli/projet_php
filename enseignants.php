<?php
session_start();
include 'db.php';

  setcookie('email', session_id(), time() + 2312321, "/"); 
setcookie('role', session_id(), time() + 2312321, "/");

if (isset($_SESSION['email']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'enseignant') {
        $email = $_SESSION['email'];
          
        
        $query = mysqli_query($conn, "SELECT * FROM enseignants WHERE email='$email'");
        if ($query && mysqli_num_rows($query) > 0) {
            $enseignant = mysqli_fetch_assoc($query);
        } else {
            die("Enseignant non trouvé.");
        }
    } else {
        header("Location: index.php?error=Accès refusé");
        exit();
    }
} else {
    header("Location: index.php?error=Vous devez vous connecter d'abord");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_etudiant'], $_POST['id_evaluation'], $_POST['id_matiere'], $_POST['note'], $_POST['date_evaluation'])) {
    $id_etudiant = mysqli_real_escape_string($conn, $_POST['id_etudiant']);
    $id_evaluation = mysqli_real_escape_string($conn, $_POST['id_evaluation']);
    $id_matiere = mysqli_real_escape_string($conn, $_POST['id_matiere']);
    $note = mysqli_real_escape_string($conn, $_POST['note']);
    $date_evaluation = mysqli_real_escape_string($conn, $_POST['date_evaluation']);


    $student_query = mysqli_query($conn, "SELECT id_etudiant FROM etudiants WHERE id_etudiant='$id_etudiant'");
    if ($student_query && mysqli_num_rows($student_query) > 0) {
  //to db
        $insert_query = mysqli_query($conn, "INSERT INTO evaluations (id_evaluation, id_etudiant, id_matiere, note, date_evaluation) 
                                             VALUES ('$id_evaluation', '$id_etudiant', '$id_matiere', '$note', '$date_evaluation')");
        if ($insert_query) {
            echo "<p style='color: green; text-align: center;'>Note ajoutée avec succès.</p>";
        } else {
            echo "<p style='color: red; text-align: center;'>Erreur lors de l'ajout de la note.</p>";
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Étudiant introuvable.</p>";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['show_students'])) {
    $query = mysqli_query($conn, "SELECT * FROM etudiants");
    if ($query && mysqli_num_rows($query) > 0) {
        echo "<h2>Liste des étudiants :</h2>";
        echo "<ul>";
        while ($etudiant = mysqli_fetch_assoc($query)) {
        
            $filiere_query = mysqli_query($conn, "SELECT nom_filiere FROM filieres WHERE id_filiere='" . $etudiant['id_filiere'] . "'");
            $filiere = mysqli_fetch_assoc($filiere_query);

       
            $evaluation_query = mysqli_query($conn, "SELECT note, id_matiere FROM evaluations WHERE id_etudiant='" . $etudiant['id_etudiant'] . "'");
            $evaluation = mysqli_fetch_assoc($evaluation_query);

     
            $matiere = null;
            if ($evaluation && isset($evaluation['id_matiere'])) {
                $matiere_query = mysqli_query($conn, "SELECT nom_matiere FROM matieres WHERE id_matiere='" . $evaluation['id_matiere'] . "'");
                $matiere = mysqli_fetch_assoc($matiere_query);
            }

            $nom_filiere = $filiere['nom_filiere'] ?? 'Non spécifiée';
            $nom_matiere = $matiere['nom_matiere'] ?? 'Non spécifiée';
            $note = $evaluation['note'] ?? 'Non noté';

            echo "<li>" . htmlspecialchars($etudiant['nom']) . " " . htmlspecialchars($etudiant['prenom']) . " - Filière : " . htmlspecialchars($nom_filiere) . " - Matière : " . htmlspecialchars($nom_matiere) . " - Note : " . htmlspecialchars($note) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Aucun étudiant trouvé.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations enseignant</title>
    <style>
        
        body {
            background-color: #f0f0f0;
            font-family: Arial, sans-serif;
        }
        .title {
            text-align: center;
            background-color: #001f3f;
            color: white;
            padding: 15px;
            border-radius: 0 0 10px 10px;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            max-width: 600px;
        }
        form {
            margin: 20px 0;
        }
        form input, form button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        form button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        form button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="title">Informations enseignant</div>
    <div class="container">
        <h1>Bienvenue, <?php echo htmlspecialchars($enseignant['nom']) . " " . htmlspecialchars($enseignant['prenom']); ?></h1>
        <form method="post">
            <legend>Entrer une note pour un étudiant</legend>
            <input type="text" name="id_etudiant" placeholder="Entrer l'ID de l'étudiant" required>
            <input type="text" name="id_evaluation" placeholder="Entrer l'ID de l'évaluation" required>
            <input type="text" name="id_matiere" placeholder="Entrer l'ID de la matière" required>
            <input type="text" name="note" placeholder="Entrer la note" required>
            <input type="date" name="date_evaluation" required>
            <button type="submit">Ajouter la note</button>
        </form>
        <form method="post">
    <legend>Modifier une note existante</legend>
    <input type="text" name="id_etudiant" placeholder="Entrer l'ID de l'étudiant" required>
    <input type="text" name="id_evaluation" placeholder="Entrer l'ID de l'évaluation" required>
    <input type="text" name="note" placeholder="Entrer la nouvelle note" required>
    <button type="submit" name="update_note">Modifier la note</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_note'], $_POST['id_etudiant'], $_POST['id_evaluation'], $_POST['note'])) {
    $id_etudiant = mysqli_real_escape_string($conn, $_POST['id_etudiant']);
    $id_evaluation = mysqli_real_escape_string($conn, $_POST['id_evaluation']);
    $note = mysqli_real_escape_string($conn, $_POST['note']);


    $evaluation_query = mysqli_query($conn, "SELECT * FROM evaluations WHERE id_etudiant='$id_etudiant' AND id_evaluation='$id_evaluation'");
    if ($evaluation_query && mysqli_num_rows($evaluation_query) > 0) {
       
        $update_query = mysqli_query($conn, "UPDATE evaluations SET note='$note' WHERE id_etudiant='$id_etudiant' AND id_evaluation='$id_evaluation'");
        if ($update_query) {
            echo "<p style='color: green; text-align: center;'>Note modifiée avec succès.</p>";
        } else {
            echo "<p style='color: red; text-align: center;'>Erreur lors de la modification de la note.</p>";
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Évaluation introuvable.</p>";
    }
}
         ?><div><!-- div pour decon -->
        <form method="post">
            <button type="submit" name="show_students" style="background-color: #001f3f;">Afficher les étudiants</button>
            <button type="submit" name="logout" style="
        background-color: #dc3545;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        text-align: center;
        margin-top: 10px;
    ">
Déconnexion
    </button>
        </form>
      
        <?php
if (isset($_POST['logout'])) {
    session_destroy();
    echo "<script>window.location.href = 'indax.php?message=Vous êtes déconnecté avec succès';</script>";
    exit();
}
?>
  
    </div>
</body>

</html>