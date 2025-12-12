<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification Faciale</title>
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
            flex-direction: column;
        }
        
        .container {
            width: 100%;
            max-width: 600px;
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
            font-size: 2rem;
            text-shadow: 0 0 10px var(--neon-violet);
        }
        
        .video-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto 2rem;
        }
        
        #video {
            width: 100%;
            border: 2px solid var(--neon-violet);
            border-radius: 5px;
        }
        
        .canvas-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto 2rem;
        }
        
        #canvas {
            width: 100%;
            border: 2px solid var(--neon-violet);
            border-radius: 5px;
            display: none;
        }
        
        .btn {
            padding: 0.8rem 1.5rem;
            background: linear-gradient(45deg, var(--neon-violet), #8a2be2);
            border: none;
            border-radius: 5px;
            color: var(--pure-white);
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin: 0.5rem;
        }
        
        .btn:hover {
            background: linear-gradient(45deg, #8a2be2, var(--neon-violet));
            box-shadow: 0 0 20px var(--neon-violet);
        }
        
        .message {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 5px;
            display: none;
        }
        
        .success {
            background-color: rgba(0, 255, 0, 0.2);
            color: #00ff00;
            border: 1px solid #00ff00;
        }
        
        .error {
            background-color: rgba(255, 0, 0, 0.2);
            color: #ff0000;
            border: 1px solid #ff0000;
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid var(--light-violet);
            border-radius: 50%;
            border-top-color: var(--neon-violet);
            animation: spin 1s ease-in-out infinite;
            margin-left: 10px;
            vertical-align: middle;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Authentification Faciale</h1>
        <p>Veuillez vous placer devant votre caméra pour vérification</p>
        
        <div class="video-container">
            <video id="video" width="500" height="375" autoplay></video>
        </div>
        
        <div class="canvas-container">
            <canvas id="canvas" width="500" height="375"></canvas>
        </div>
        
        <button id="capture-btn" class="btn">Capturer l'image</button>
        <button id="verify-btn" class="btn" disabled>Vérifier</button>
        <button id="retry-btn" class="btn" style="display: none;">Réessayer</button>
        
        <div id="message" class="message"></div>
    </div>

    <script>
        // Variables globales
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let context = canvas.getContext('2d');
        let captureBtn = document.getElementById('capture-btn');
        let verifyBtn = document.getElementById('verify-btn');
        let retryBtn = document.getElementById('retry-btn');
        let messageDiv = document.getElementById('message');
        let capturedImage = null;
        
        // Accéder à la webcam
        if(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    video.srcObject = stream;
                })
                .catch(function(error) {
                    showMessage("Erreur d'accès à la caméra: " + error.message, 'error');
                });
        }
        
        // Capturer l'image
        captureBtn.addEventListener('click', function() {
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            canvas.style.display = 'block';
            video.style.display = 'none';
            capturedImage = canvas.toDataURL('image/png');
            captureBtn.disabled = true;
            verifyBtn.disabled = false;
            showMessage("Image capturée. Cliquez sur 'Vérifier' pour l'authentification.", 'success');
        });
        
        // Vérifier l'image
        verifyBtn.addEventListener('click', function() {
            if (!capturedImage) return;
            
            verifyBtn.innerHTML = 'Vérification en cours <span class="loading"></span>';
            verifyBtn.disabled = true;
            
            // Envoyer l'image au serveur pour vérification
            fetch('verify_face.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ image: capturedImage.split(',')[1] })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage("Authentification réussie! Redirection en cours...", 'success');
                    // Rediriger vers la page d'accueil après 2 secondes
                    setTimeout(() => {
                        window.location.href = 'accueil.php';
                    }, 2000);
                } else {
                    showMessage("Échec de l'authentification: " + data.message, 'error');
                    retryBtn.style.display = 'inline-block';
                    verifyBtn.style.display = 'none';
                }
            })
            .catch(error => {
                showMessage("Erreur lors de la vérification: " + error, 'error');
                retryBtn.style.display = 'inline-block';
                verifyBtn.style.display = 'none';
            })
            .finally(() => {
                verifyBtn.innerHTML = 'Vérifier';
            });
        });
        
        // Réessayer
        retryBtn.addEventListener('click', function() {
            canvas.style.display = 'none';
            video.style.display = 'block';
            captureBtn.disabled = false;
            verifyBtn.disabled = true;
            verifyBtn.style.display = 'inline-block';
            retryBtn.style.display = 'none';
            messageDiv.style.display = 'none';
        });
        
        // Afficher un message
        function showMessage(msg, type) {
            messageDiv.textContent = msg;
            messageDiv.className = 'message ' + type;
            messageDiv.style.display = 'block';
        }
    </script>
</body>
</html>