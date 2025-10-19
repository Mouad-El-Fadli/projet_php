<?php
session_start();
include 'db.php';

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    
    $table_map = [
        'enseignant' => 'enseignants',
        'etudiant' => 'etudiants',
        'admin' => 'admins'
    ];

    if (!empty($email) && !empty($password) && !empty($role)) {
      
        if (array_key_exists($role, $table_map)) {
            $table = $table_map[$role];
            $query = mysqli_query($conn, "SELECT * FROM $table WHERE email='$email'");
            if ($query && mysqli_num_rows($query) > 0) {
                $data = mysqli_fetch_assoc($query);
               
                if ($password === $data['mot_de_passe']) {
                    $_SESSION['email'] = $data['email'];
                    $_SESSION['role'] = $role;

                 
                    if ($role == 'enseignant') {
                        header("Location: enseignants.php");
                    } elseif ($role == 'etudiant') {
                        header("Location: etudiants.php");
                    } elseif ($role == 'admin') {
                        header("Location: admins.php");
                    }
                    exit();
                } else {
                    echo "<p style='color:red; text-align:center;'>Mot de passe incorrect.</p>";
                }
            } else {
                echo "<p style='color:red; text-align:center;'>Email non trouvé.</p>";
            }
        } else {
            echo "<p style='color:red; text-align:center;'>Rôle invalide.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Veuillez remplir tous les champs.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Formulaire</title>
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
      align-items: center;
      justify-content: center;
      gap: 40px;
      padding: 20px;
    }

    .image-box img {
      width: 250px;
      height: 250px;
      border-radius: 10px;
      object-fit: cover;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .container {
      background-color: var(--white);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      width: 300px;
    }

    legend {
      font-size: 22px;
      font-weight: bold;
      color: var(--navy);
      margin-bottom: 15px;
      text-align: center;
    }

    input[type="email"],
    input[type="password"],
    select {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    input[type="submit"] {
      background-color: var(--navy);
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
    }

    input[type="submit"]:hover {
      background-color: var(--hover-blue);
    }

    footer {
      background-color: #001f3f;
      color: white;
      text-align: center;
      padding: 20px 0;
      font-size: 14px;
    }

    footer a {
      color: #00bfff;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    .contact-info {
      font-weight: bold;
    }

    .university-info {
      margin-top: 15px;
    }

    .university-info p {
      margin: 5px 0;
    }

    @media (max-width: 768px) {
      .content {
        flex-direction: column;
      }

      .image-box img {
        width: 200px;
        height: 200px;
      }
    }
  </style>
</head>
<body>
  <div class="title"> Présentation projet  de l'Ecole Supérieure de Technologie</div>
  <div class="content">
    <div class="image-box">
      <img src="https://1.bp.blogspot.com/-uxRRW-gnf4c/X2eH41WkpqI/AAAAAAABYdA/iagGxmm_Q6MYP_-K70bZGYFMgrjH9fkgACLcBGAsYHQ/s565/EST%2BSal%25C3%25A9.jpg" />
    </div>
    <div class="container">
      <legend>Bienvenue dans notre espace</legend>
      <form action="indax.php" method="post">
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Mot de passe" required />
        <select name="role" required>
          <option value="enseignant">Enseignant</option>
          <option value="etudiant">Étudiant</option>
          <option value="admin">Administrateur</option>
        </select>
        <input type="submit" name="submit" value="Connexion" />
      </form>
    </div>
  </div>
  <footer>
    <div class="contact-info">
    
      <p>Email: <a href="mailto:elfadlimoad@gmail.com">elfadlimoad@gmail.com</a></p>
    </div>
    <div class="university-info">
      <p><strong>Université de Rabat</strong></p>
      <p>Adresse: Avenue Hassan II, Salé, Maroc</p>
    </div>
    <div class="copyright">
      <p>&copy; 2025 - Tous droits réservés</p>
    </div>
  </footer>
</body>
</html>