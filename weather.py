#!/usr/bin/env python3
"""
weather.py - Fetches weather data from Open-Meteo API (free, no key required)
Usage: python3 weather.py <city_name>
Outputs JSON with current conditions and hourly forecast.
"""

import sys
import json
import urllib.request
import urllib.parse

# Tunisian cities with coordinates
CITIES = {
    "tunis": (36.8065, 10.1815),
    "sousse": (35.8256, 10.6084),
    "sfax": (34.7406, 10.7603),
    "bizerte": (37.2744, 9.8739),
    "monastir": (35.7770, 10.8262),
    "hammamet": (36.4000, 10.6167),
    "djerba": (33.8076, 10.8451),
    "tozeur": (33.9197, 8.1335),
    "kairouan": (35.6781, 10.0963),
    "gabes": (33.8815, 10.0982),
    "nabeul": (36.4513, 10.7356),
    "ariana": (36.8625, 10.1956),
    "ben arous": (36.7531, 10.2283),
    "manouba": (36.8101, 10.0956),
    "zaghouan": (36.4029, 10.1429),
    "beja": (36.7256, 9.1817),
    "jendouba": (36.5011, 8.7803),
    "le kef": (36.1742, 8.7049),
    "siliana": (36.0849, 9.3708),
    "sidi bouzid": (35.0382, 9.4849),
    "kasserine": (35.1676, 8.8365),
    "gafsa": (34.4250, 8.7842),
    "medenine": (33.3549, 10.5055),
    "tataouine": (32.9297, 10.4518),
    "kebili": (33.7044, 8.9690),
}

WEATHER_CODES = {
    0: "ciel dégagé", 1: "principalement dégagé", 2: "partiellement nuageux",
    3: "couvert", 45: "brouillard", 48: "brouillard givrant",
    51: "bruine légère", 53: "bruine modérée", 55: "bruine dense",
    61: "pluie légère", 63: "pluie modérée", 65: "pluie forte",
    71: "neige légère", 73: "neige modérée", 75: "neige forte",
    80: "averses légères", 81: "averses modérées", 82: "averses violentes",
    95: "orage", 96: "orage avec grêle", 99: "orage violent",
}


def fetch_weather(lat, lon):
    """Fetch current + hourly weather from Open-Meteo."""
    params = {
        "latitude": lat,
        "longitude": lon,
        "current": "temperature_2m,relative_humidity_2m,weather_code,uv_index",
        "hourly": "temperature_2m,relative_humidity_2m,uv_index",
        "timezone": "Africa/Tunis",
        "forecast_days": 1,
    }
    url = "https://api.open-meteo.com/v1/forecast?" + urllib.parse.urlencode(params)
    req = urllib.request.Request(url, headers={"User-Agent": "WeatherAppTN/1.0"})
    with urllib.request.urlopen(req, timeout=10) as resp:
        return json.loads(resp.read().decode())


def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "Ville non spécifiée."}))
        return

    city_input = sys.argv[1].strip().lower()
    if city_input not in CITIES:
        # Try partial match
        matches = [k for k in CITIES if city_input in k or k in city_input]
        if len(matches) == 1:
            city_input = matches[0]
        else:
            print(json.dumps({
                "error": f"Ville '{sys.argv[1]}' non trouvée. Essayez: "
                         + ", ".join(sorted(CITIES.keys()))
            }))
            return

    lat, lon = CITIES[city_input]

    try:
        raw = fetch_weather(lat, lon)
    except Exception as e:
        print(json.dumps({"error": f"Erreur API: {str(e)}"}))
        return

    cur = raw.get("current", {})
    hourly_raw = raw.get("hourly", {})

    # Build current object
    current = {
        "temp": cur.get("temperature_2m", 0),
        "humidity": cur.get("relative_humidity_2m", 0),
        "uv": cur.get("uv_index", 0),
        "description": WEATHER_CODES.get(cur.get("weather_code", 0), "inconnu"),
    }

    # Build hourly list (every 3 hours)
    times = hourly_raw.get("time", [])
    temps = hourly_raw.get("temperature_2m", [])
    hums = hourly_raw.get("relative_humidity_2m", [])
    uvs = hourly_raw.get("uv_index", [])

    hourly = []
    for i in range(0, len(times), 3):
        if i >= len(temps):
            break
        t = times[i]
        # Extract hour HH:MM from ISO timestamp
        hour_str = t.split("T")[1] if "T" in t else t
        hourly.append({
            "time": hour_str,
            "temp": round(temps[i]) if temps[i] is not None else "--",
            "humidity": hums[i] if i < len(hums) and hums[i] is not None else "--",
            "uv": round(uvs[i], 1) if i < len(uvs) and uvs[i] is not None else "--",
        })

    result = {
        "city": city_input.capitalize(),
        "current": current,
        "hourly": hourly[:8],
    }
    print(json.dumps(result, ensure_ascii=False))


if __name__ == "__main__":
    main()