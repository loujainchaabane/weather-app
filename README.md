Météo Tunisie — Documentation

Technologies : PHP, CSS, Python (sans Flask)
Source des données : Open-Meteo API

1. Structure du projet
Assurez-vous que ces 5 fichiers sont dans le même dossier (ex: weather-app) :
- home_page.php : Page d'accueil
- formulair.php : Formulaire de saisie de la ville
- dashboard.php : Tableau de bord (Résultats météo)
- contact.php : Page de contact et sources
- weather.py : Script Python pour l'API

2. Prérequis
- PHP (7.4 ou supérieur) installé.
- Python 3 installé (Cochez "Add Python to PATH" sur Windows).
- Une connexion Internet.

3. Lancement de l'application

Étape 1 : Ouvrir le terminal dans le dossier du projet.
cd chemin/vers/weather-app

Étape 2 : Lancer le serveur PHP.
php -S localhost:8000

Étape 3 : Ouvrir le navigateur à l'adresse :
http://localhost:8000/home_page.php

4. Comment utiliser l'application ?
1. Cliquez sur "Commencer".
2. Entrez une ville tunisienne (ex: Tunis, Sousse, Sfax, Hammamet).
3. Cliquez sur "Voir la météo".
4. Consultez la température, l'index UV, l'humidité et les prévisions horaires.

5. Dépannage Rapide
- Erreur inconnue (Dashboard) : Modifiez dashboard.php et remplacez 'python' par le chemin complet (ex: C:\Python312\python.exe).
- Page blanche : Vérifiez que le serveur PHP tourne dans le bon dossier.
- Ville introuvable : Vérifiez l'orthographe. Seules les villes dans weather.py sont acceptées.
