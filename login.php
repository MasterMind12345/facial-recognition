<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Authentification Faciale</title>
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
            max-width: 400px;
            padding: 2rem;
            background-color: rgba(10, 10, 10, 0.8);
            border-radius: 10px;
            box-shadow: 0 0 20px var(--neon-violet);
            border: 1px solid var(--neon-violet);
        }
        
        h1 {
            text-align: center;
            color: var(--neon-violet);
            margin-bottom: 2rem;
            font-size: 2rem;
            text-shadow: 0 0 10px var(--neon-violet);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--light-violet);
        }
        
        input {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--deep-black);
            border: 1px solid var(--neon-violet);
            border-radius: 5px;
            color: var(--pure-white);
            font-size: 1rem;
        }
        
        input:focus {
            outline: none;
            box-shadow: 0 0 10px var(--neon-violet);
        }
        
        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--neon-violet), #8a2be2);
            border: none;
            border-radius: 5px;
            color: var(--pure-white);
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            background: linear-gradient(45deg, #8a2be2, var(--neon-violet));
            box-shadow: 0 0 20px var(--neon-violet);
        }
        
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--light-violet);
        }
        
        .register-link a {
            color: var(--neon-violet);
            text-decoration: none;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Connexion</h1>
        <form action="process_login.php" method="POST">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="submit-btn">Se connecter</button>
        </form>
        
        <div class="register-link">
            Pas encore inscrit? <a href="inscription.php">Inscrivez-vous</a>
        </div>
    </div>
</body>
</html>