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
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $grade = $_POST['grade'];
    $salle_classe = $_POST['salle_classe'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Gérer l'upload de l'image
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($_FILES["photo"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    // Vérifier si le fichier est une image
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if ($check === false) {
        die("Le fichier n'est pas une image.");
    }
    
    // Vérifier la taille du fichier (max 5MB)
    if ($_FILES["photo"]["size"] > 5000000) {
        die("Désolé, votre fichier est trop volumineux.");
    }
    
    // Autoriser certains formats de fichier
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        die("Désolé, seuls les fichiers JPG, JPEG et PNG sont autorisés.");
    }
    
    // Déplacer le fichier uploadé
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        // Insérer les données dans la base de données
        $stmt = $conn->prepare("INSERT INTO users (nom, grade, salle_classe, password, photo_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nom, $grade, $salle_classe, $password, $target_file);
        
        if ($stmt->execute()) {
            // Stocker les informations de l'utilisateur dans la session
            $_SESSION['user_nom'] = $nom;
            $_SESSION['user_photo_path'] = $target_file;
            
            // Rediriger vers la page de connexion
            header("Location: login.php?inscription=success");
            exit();
        } else {
            echo "Erreur: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo "Désolé, une erreur s'est produite lors du téléchargement de votre fichier.";
    }
}

$conn->close();
?>