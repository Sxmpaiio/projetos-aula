@props(['nome', 'preco', 'foto'])
 
<div style="border:1px solid #ccc; padding:15px; margin:10px; width:250px;">
 
    <img src="{{ $foto }}" width="200">
 
    <h2>{{ $nome }}</h2>
 
    <p>Preço: R$ {{ $preco }}</p>
 
</div>
 