<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> </title>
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
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #4CAF50;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Accès au Groupe</h2>
        
        @if(session('erreur'))
            <div class="error">
                {{ session('erreur') }}
            </div>
        @endif

        <form action="{{ route('validation') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nom">Nom du stagiaire :</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="form-group">
                <label for="groupe">Groupe :</label>
                <select id="groupe" name="groupe" required>
                    <option value="">-- Sélectionnez un groupe --</option>
                    @foreach($groupes as $groupe)
                        <option value="{{ $groupe }}">{{ $groupe }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="code">Code d'accès :</label>
                <input type="text" id="code" name="code" required>
            </div>

            <button type="submit">Valider</button>
        </form>
    </div>
</body>
</html>