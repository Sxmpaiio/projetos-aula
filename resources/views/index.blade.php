<!DOCTYPE html>
<html>
<head>
    <title>Lista de Produtos</title>
</head>
<body>
 
    <h1>Lista de Produtos</h1>
 
    @foreach($produtos as $produto)
 
        <x-produto-card
            :nome="$produto['nome']"
            :preco="$produto['preco']"
            :foto="$produto['foto']"
        />
 
    @endforeach
 
</body>
</html>
 