<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Authentification Faciale</title>
    <style>
        :root {
            --neon-violet: #bc13fe;
            --deep-black: #0a0a0a;
            --pure-white: #ffffff;
            --light-violet: #d46ff9;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--deep-black);
            color: var(--pure-white);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            padding: 2rem;
            background-color: rgba(10, 10, 10, 0.8);
            border-radius: 10px;
            box-shadow: 0 0 20px var(--neon-violet);
            border: 1px solid var(--neon-violet);
            text-align: center;
        }
        
        h1 {
            text-align: center;
            color: var(--neon-violet);
            margin-bottom: 2rem;
            font-size: 2.5rem;
            text-shadow: 0 0 10px var(--neon-violet);
        }
        
        .welcome-message {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: var(--light-violet);
        }
        
        .user-info {
            background-color: rgba(188, 19, 254, 0.1);
            border: 1px solid var(--neon-violet);
            border-radius: 5px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: left;
        }
        
        .user-info h2 {
            color: var(--neon-violet);
            margin-top: 0;
        }
        
        .user-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 3px solid var(--neon-violet);
            object-fit: cover;
            margin: 0 auto 1rem;
            display: block;
        }
        
        .logout-btn {
            padding: 0.8rem 1.5rem;
            background: linear-gradient(45deg, var(--neon-violet), #8a2be2);
            border: none;
            border-radius: 5px;
            color: var(--pure-white);
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: linear-gradient(45deg, #8a2be2, var(--neon-violet));
            box-shadow: 0 0 20px var(--neon-violet);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenue sur votre espace</h1>
        
        <?php
        session_start();
        
        // Vérifier si l'utilisateur est authentifié
        if (!isset($_SESSION['authenticated'])) {
            header("Location: login.php");
            exit();
        }
        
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
        
        // Récupérer les informations de l'utilisateur
        $stmt = $conn->prepare("SELECT nom, grade, salle_classe, photo_path FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            echo '<div class="welcome-message">Bienvenue, ' . htmlspecialchars($user['nom']) . '!</div>';
            
            echo '<div class="user-info">';
            echo '<img src="' . htmlspecialchars($user['photo_path']) . '" alt="Photo de profil" class="user-photo">';
            echo '<h2>Informations du compte</h2>';
            echo '<p><strong>Nom:</strong> ' . htmlspecialchars($user['nom']) . '</p>';
            echo '<p><strong>Grade:</strong> ' . htmlspecialchars($user['grade']) . '</p>';
            echo '<p><strong>Salle de classe:</strong> ' . htmlspecialchars($user['salle_classe']) . '</p>';
            echo '</div>';
        }
        
        $stmt->close();
        $conn->close();
        ?>
        
        <form action="logout.php" method="post">
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </div>
</body>
</html>