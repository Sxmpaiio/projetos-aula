<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maior de Idade</title>
</head>
<body>
 
    <h1>Olá {{ $nome }}</h1>
 
    @if($idade >= 18)
        <h2>A pessoa é maior de idade.</h2>
    @else
        <h2>A pessoa é menor de idade.</h2>
    @endif
 
</body>
</html>
