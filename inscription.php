<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Authentification Faciale</title>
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
            max-width: 500px;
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
        
        input, select {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--deep-black);
            border: 1px solid var(--neon-violet);
            border-radius: 5px;
            color: var(--pure-white);
            font-size: 1rem;
        }
        
        input:focus, select:focus {
            outline: none;
            box-shadow: 0 0 10px var(--neon-violet);
        }
        
        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--deep-black), #1a1a1a);
            border: 2px dashed var(--neon-violet);
            color: var(--light-violet);
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-btn:hover {
            background: linear-gradient(45deg, #1a1a1a, var(--deep-black));
            box-shadow: 0 0 15px var(--neon-violet);
        }
        
        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .preview-image {
            margin-top: 1rem;
            max-width: 150px;
            max-height: 150px;
            display: none;
            border: 2px solid var(--neon-violet);
            border-radius: 5px;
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
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--light-violet);
        }
        
        .login-link a {
            color: var(--neon-violet);
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Inscription</h1>
        <form action="process_inscription.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            
            <div class="form-group">
                <label for="grade">Grade</label>
                <select id="grade" name="grade" required>
                    <option value="">Sélectionnez votre grade</option>
                    <option value="Delegue">Délégué</option>
                    <option value="Enseignant">Enseignant</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="salle_classe">Salle de classe</label>
                <input type="text" id="salle_classe" name="salle_classe" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label>Photo de profil (pour reconnaissance faciale)</label>
                <div class="file-upload">
                    <div class="file-upload-btn">
                        <span id="file-label">Choisir une photo</span>
                        <input type="file" class="file-upload-input" id="photo" name="photo" accept="image/*" required>
                    </div>
                </div>
                <img id="preview" class="preview-image" alt="Aperçu de l'image">
            </div>
            
            <button type="submit" class="submit-btn">S'inscrire</button>
        </form>
        
        <div class="login-link">
            Déjà inscrit? <a href="login.php">Connectez-vous</a>
        </div>
    </div>

    <script>
        // Aperçu de l'image uploadée
        document.getElementById('photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('preview');
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                    document.getElementById('file-label').textContent = file.name;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>