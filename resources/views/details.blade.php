<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>  </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        h2 {
            text-align: center;
            color: #000000ff;
            margin-bottom: 25px;
            padding-bottom: 10px;
        }
        .info-group {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f9f9f9;
            
        }
        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 150px;
        }
        .info-value {
            color: #333;
        }
        .back-button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #2196F3;
            color: white;
            text-align: center;
            text-decoration: none;
            
            margin-top: 20px;
            font-weight: bold;
        }
        .back-button:hover {
            background-color: #0b7dda;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Détails du Groupe</h2>
        
        <div class="info-group">
            <span class="info-label">Nom du stagiaire :</span>
            <span class="info-value">{{ $nom }}</span>
        </div>

        <div class="info-group">
            <span class="info-label">Groupe :</span>
            <span class="info-value">{{ $groupe }}</span>
        </div>

        <div class="info-group">
            <span class="info-label">Filière :</span>
            <span class="info-value">{{ $filiere }}</span>
        </div>

        <div class="info-group">
            <span class="info-label">Année :</span>
            <span class="info-value">{{ $année }}</span>
        </div>

        <a href="{{ route('accueil') }}" class="back-button">Retour au formulaire</a>
    </div>
</body>
</html>