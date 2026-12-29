<!-- index.php - Home Page -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App - Home</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { background: rgba(255,255,255,0.95); padding: 40px 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); text-align: center; max-width: 500px; width: 90%; }
        h1 { color: #1e3c72; font-size: 2.5em; margin-bottom: 10px; }
        .icon { font-size: 4em; margin: 20px 0; }
        p { color: #555; font-size: 1.1em; margin-bottom: 30px; line-height: 1.6; }
        .btn { display: inline-block; padding: 14px 35px; background: #2a5298; color: white; text-decoration: none; border-radius: 30px; font-size: 1.1em; transition: background 0.3s, transform 0.2s; }
        .btn:hover { background: #1e3c72; transform: translateY(-2px); }
        .nav-links { margin-top: 20px; }
        .nav-links a { color: #2a5298; text-decoration: none; margin: 0 10px; font-size: 0.95em; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🌤️</div>
        <h1>Météo Tunisie</h1>
        <p>Bienvenue! Obtenez la météo en temps réel pour n'importe quelle ville tunisienne. UV, humidité et température tout au long de la journée.</p>
        <a href="formulair.php" class="btn">Commencer</a>
        <div class="nav-links">
            <a href="contact.php">Contact</a>
        </div>
    </div>
</body>
</html>