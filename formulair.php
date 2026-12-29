<!-- form.php - Location Form Page -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App - Choose City</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { background: rgba(255,255,255,0.95); padding: 40px 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); text-align: center; max-width: 500px; width: 90%; }
        h1 { color: #1e3c72; font-size: 2em; margin-bottom: 10px; }
        .sub { color: #666; margin-bottom: 30px; }
        label { display: block; text-align: left; color: #333; font-weight: bold; margin-bottom: 8px; }
        input[type="text"] { width: 100%; padding: 14px 18px; border: 2px solid #ddd; border-radius: 12px; font-size: 1em; outline: none; transition: border 0.3s; }
        input[type="text"]:focus { border-color: #2a5298; }
        .btn { margin-top: 20px; width: 100%; padding: 14px; background: #2a5298; color: white; border: none; border-radius: 30px; font-size: 1.1em; cursor: pointer; transition: background 0.3s, transform 0.2s; }
        .btn:hover { background: #1e3c72; transform: translateY(-2px); }
        .back { display: inline-block; margin-top: 15px; color: #2a5298; text-decoration: none; font-size: 0.95em; }
        .back:hover { text-decoration: underline; }
        .hint { margin-top: 15px; font-size: 0.85em; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📍 Choisir une ville</h1>
        <p class="sub">Entrez le nom de la ville tunisienne</p>
        <form action="dashboard.php" method="GET">
            <label for="city">Ville tunisienne:</label>
            <input type="text" id="city" name="city" placeholder="Ex: Tunis, Sousse, Sfax..." required>
            <button type="submit" class="btn">Voir la météo</button>
        </form>
        <p class="hint">Villes populaires: Tunis, Sousse, Sfax, Bizerte, Monastir, Hammamet, Djerba, Tozeur</p>
        <a href="home_page.php" class="back">← Retour à l'accueil</a>
    </div>
</body>
</html>