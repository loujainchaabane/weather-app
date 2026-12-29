<!-- contact.php - Contact Information Page -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App - Contact</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: rgba(255,255,255,0.95); padding: 40px 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); max-width: 500px; width: 90%; }
        h1 { color: #1e3c72; font-size: 2em; margin-bottom: 5px; text-align: center; }
        .sub { color: #666; text-align: center; margin-bottom: 30px; }
        .info-item { display: flex; align-items: center; padding: 18px 0; border-bottom: 1px solid #eee; }
        .info-item:last-of-type { border-bottom: none; }
        .info-item .icon { font-size: 1.8em; margin-right: 18px; width: 40px; text-align: center; }
        .info-item .text { flex: 1; }
        .info-item .text .label { color: #999; font-size: 0.85em; }
        .info-item .text .value { color: #1e3c72; font-weight: bold; font-size: 1.05em; word-break: break-all; }
        .info-item .text .value a { color: #2a5298; text-decoration: none; }
        .info-item .text .value a:hover { text-decoration: underline; }
        .nav { text-align: center; margin-top: 25px; }
        .nav a { display: inline-block; padding: 12px 30px; background: #2a5298; color: white; text-decoration: none; border-radius: 30px; margin: 5px; font-weight: bold; transition: background 0.3s, transform 0.2s; }
        .nav a:hover { background: #1e3c72; transform: translateY(-2px); }
        .sources { margin-top: 30px; padding-top: 20px; border-top: 2px dashed #ddd; }
        .sources h3 { color: #1e3c72; margin-bottom: 12px; font-size: 1.1em; }
        .sources ul { list-style: none; }
        .sources li { padding: 6px 0; color: #555; font-size: 0.9em; }
        .sources li::before { content: "🔗 "; }
        .sources a { color: #2a5298; text-decoration: none; }
        .sources a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📞 Contact</h1>
        <p class="sub">Informations et sources</p>

        <div class="info-item">
            <div class="icon">📱</div>
            <div class="text">
                <div class="label">Téléphone</div>
                <div class="value"><a href="tel:+21612345678">+216 12 345 678</a></div>
            </div>
        </div>

        <div class="info-item">
            <div class="icon">📷</div>
            <div class="text">
                <div class="label">Instagram</div>
                <div class="value"><a href="https://instagram.com/weatherapp_tn" target="_blank">@weatherapp_tn</a></div>
            </div>
        </div>

        <div class="info-item">
            <div class="icon">✉️</div>
            <div class="text">
                <div class="label">Email</div>
                <div class="value"><a href="mailto:contact@weatherapp.tn">contact@weatherapp.tn</a></div>
            </div>
        </div>

        <div class="sources">
            <h3>Sources des données</h3>
            <ul>
                <li><a href="https://open-meteo.com/" target="_blank">Open-Meteo API</a> — météo, UV, humidité</li>
                <li><a href="https://www.instagram.com/weatherapp_tn" target="_blank">Instagram @weatherapp_tn</a></li>
                <li><a href="https://www.meteo.tn" target="_blank">Institut National de la Météorologie (Tunisie)</a></li>
            </ul>
        </div>

        <div class="nav">
            <a href="home_page.php">🏠 Accueil</a>
            <a href="formulair.php">📍 Changer de ville</a>
        </div>
    </div>
</body>
</html>