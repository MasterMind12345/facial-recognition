<?php
session_start();

// Configuration de la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "facial_auth";

// Créer la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $password = $_POST['password'];
    
    // Préparer et exécuter la requête
    $stmt = $conn->prepare("SELECT id, nom, password, photo_path FROM users WHERE nom = ?");
    $stmt->bind_param("s", $nom);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Vérifier le mot de passe
        if (password_verify($password, $user['password'])) {
            // Stocker les informations de l'utilisateur dans la session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_photo_path'] = $user['photo_path'];
            
            // Rediriger vers la page d'authentification faciale
            header("Location: facial_auth.php");
            exit();
        } else {
            // Mot de passe incorrect
            header("Location: login.php?error=invalid_credentials");
            exit();
        }
    } else {
        // Utilisateur non trouvé
        header("Location: login.php?error=user_not_found");
        exit();
    }
    
    $stmt->close();
}

$conn->close();
?>