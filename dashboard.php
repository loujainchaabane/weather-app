<!-- dashboard.php - Dashboard displaying weather via Python -->
<?php
$city = isset($_GET['city']) ? trim($_GET['city']) : '';
if (empty($city)) {
    header('Location: formulair.php');
    exit;
}
// Call Python script with city parameter

// Call Python script with city parameter
$python = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'python' : 'python3';
$script = __DIR__ . DIRECTORY_SEPARATOR . 'weather.py';
$command = $python . ' ' . escapeshellarg($script) . ' ' . escapeshellarg($city) . ' 2>&1';
$output = shell_exec($command);
$data = json_decode($output, true);

// --- DEBUG BLOCK ---
if (!$data || isset($data['error'])) {
    $error = isset($data['error']) ? $data['error'] : 'Erreur inconnue. Vérifiez le nom de la ville.';
    // This will print exactly what Python tried to run, and what it returned.
    echo "<div style='background:white; color:red; padding:20px; font-family:monospace;'>";
    echo "<h3>DEBUG INFO</h3>";
    echo "<b>Command run:</b> " . htmlspecialchars($command) . "<br><br>";
    echo "<b>Raw Output from Python:</b><br>";
    echo "<pre>" . htmlspecialchars(var_export($output, true)) . "</pre>";
    echo "</div>";
    exit; // Stop the rest of the page from loading so we can see this
}
// -------------------
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App - Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 700px; margin: 0 auto; }
        .header { text-align: center; color: white; margin-bottom: 30px; }
        .header h1 { font-size: 2.2em; }
        .header p { font-size: 1.1em; opacity: 0.85; margin-top: 5px; }
        .error { background: #ffdddd; color: #b00; padding: 20px; border-radius: 12px; text-align: center; margin-bottom: 20px; }
        .error a { color: #2a5298; }
        .card { background: rgba(255,255,255,0.95); border-radius: 20px; padding: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); margin-bottom: 20px; }
        .main-weather { display: flex; justify-content: space-around; align-items: center; flex-wrap: wrap; gap: 20px; }
        .temp-big { text-align: center; }
        .temp-big .value { font-size: 4em; font-weight: bold; color: #1e3c72; }
        .temp-big .unit { font-size: 1.5em; color: #2a5298; }
        .temp-big .desc { color: #555; font-size: 1.1em; margin-top: 5px; text-transform: capitalize; }
        .details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px; }
        .detail-card { background: #f0f4ff; border-radius: 15px; padding: 20px; text-align: center; }
        .detail-card .icon { font-size: 2em; }
        .detail-card .label { color: #666; font-size: 0.9em; margin: 8px 0 4px; }
        .detail-card .value { font-size: 1.8em; font-weight: bold; color: #1e3c72; }
        .hourly { margin-top: 25px; }
        .hourly h3 { color: #1e3c72; margin-bottom: 15px; }
        .hourly-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 12px; }
        .hour-item { background: #f0f4ff; border-radius: 12px; padding: 12px; text-align: center; }
        .hour-item .h { color: #666; font-size: 0.85em; }
        .hour-item .t { font-size: 1.3em; font-weight: bold; color: #1e3c72; margin: 4px 0; }
        .hour-item .u { color: #e67e22; font-size: 0.8em; }
        .hour-item .hu { color: #2980b9; font-size: 0.8em; }
        .nav { text-align: center; margin-top: 25px; }
        .nav a { display: inline-block; padding: 12px 30px; background: white; color: #1e3c72; text-decoration: none; border-radius: 30px; margin: 5px; font-weight: bold; transition: background 0.3s, transform 0.2s; }
        .nav a:hover { background: #e0e8ff; transform: translateY(-2px); }
        .footer-note { text-align: center; color: rgba(255,255,255,0.7); margin-top: 25px; font-size: 0.85em; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌡️ Météo à <?php echo htmlspecialchars(ucfirst($city)); ?></h1>
            <p>Données en temps réel</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error">
                <p>⚠️ <?php echo htmlspecialchars($error); ?></p>
                <p><a href="formulair.php">← Réessayer avec une autre ville</a></p>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="main-weather">
                    <div class="temp-big">
                        <div class="value"><?php echo round($data['current']['temp']); ?><span class="unit">°C</span></div>
                        <div class="desc"><?php echo htmlspecialchars($data['current']['description']); ?></div>
                    </div>
                </div>
                <div class="details">
                    <div class="detail-card">
                        <div class="icon">☀️</div>
                        <div class="label">Index UV</div>
                        <div class="value"><?php echo $data['current']['uv']; ?></div>
                    </div>
                    <div class="detail-card">
                        <div class="icon">💧</div>
                        <div class="label">Humidité</div>
                        <div class="value"><?php echo $data['current']['humidity']; ?>%</div>
                    </div>
                </div>
                <div class="hourly">
                    <h3>📊 Aujourd'hui — température, UV & humidité</h3>
                    <div class="hourly-grid">
                        <?php foreach ($data['hourly'] as $h): ?>
                            <div class="hour-item">
                                <div class="h"><?php echo $h['time']; ?></div>
                                <div class="t"><?php echo $h['temp']; ?>°</div>
                                <div class="u">UV <?php echo $h['uv']; ?></div>
                                <div class="hu">💧<?php echo $h['humidity']; ?>%</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="nav">
            <a href="home_page.php">🏠 Accueil</a>
            <a href="formulair.php">📍 Changer de ville</a>
            <a href="contact.php">📞 Contact</a>
        </div>
        <div class="footer-note">Source: Open-Meteo API</div>
    </div>
</body>
</html>