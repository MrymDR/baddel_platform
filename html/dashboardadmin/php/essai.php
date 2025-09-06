<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout de lignes dynamiques</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        
        button {
            padding: 8px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        
        button:hover {
            background-color: #45a049;
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
        }
        
        .execute-btn {
            background-color: #2196F3;
        }
        
        .execute-btn:hover {
            background-color: #0b7dda;
        }
        
        input[type="text"] {
            padding: 6px;
            width: 90%;
        }
    </style>
</head>
<body>
    <form method="post" action="process.php">
    <button type="button" id="addRowBtn">Ajouter une nouvelle ligne</button>
        
        <table id="dataTable">
            <thead>
                <tr>
                    <th>Champ 1</th>
                    <th>Champ 2</th>
                    <th>Champ 3</th>
                    <th>Champ 4</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Les nouvelles lignes seront ajoutées ici -->
            </tbody>
        </table>
        
        <button type="submit" name="submit_all">Soumettre toutes les lignes</button>
    </form>

    <script>
        let rowCount = 0;
        
        document.getElementById('addRowBtn').addEventListener('click', function() {
            const tbody = document.querySelector('#dataTable tbody');
            const newRow = document.createElement('tr');
            rowCount++;
            
            // Création des 4 champs
            for (let i = 1; i <= 4; i++) {
                const td = document.createElement('td');
                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'lignes[' + rowCount + '][champ' + i + ']';
                input.placeholder = 'Valeur champ ' + i;
                input.required = true;
                td.appendChild(input);
                newRow.appendChild(td);
            }
            
            // Ajout du bouton Exécuter
            const actionTd = document.createElement('td');
            const executeBtn = document.createElement('button');
            executeBtn.type = 'submit';
            executeBtn.name = 'execute_row';
            executeBtn.value = rowCount;
            executeBtn.textContent = 'Exécuter';
            executeBtn.className = 'execute-btn';
            actionTd.appendChild(executeBtn); 
            newRow.appendChild(actionTd);
            tbody.appendChild(newRow);
        });
    </script>
</body>
</html>