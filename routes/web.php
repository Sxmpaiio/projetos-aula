<?php
 
use Illuminate\Support\Facades\Route;
 
Route::get('/', function () {
 
   $produtos = [
 
    [
        'nome' => 'Notebook',
        'preco' => 3500,
        'foto' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400'
    ],
 
    [
        'nome' => 'Mouse',
        'preco' => 80,
        'foto' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400'
    ],
 
    [
        'nome' => 'Teclado',
        'preco' => 150,
        'foto' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?w=400'
    ]
 
];
 
    return view('index', [
        'produtos' => $produtos
    ]);
 
});
 