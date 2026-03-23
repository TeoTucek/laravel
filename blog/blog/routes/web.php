<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Nova ruta za blog
Route::get('/blog', function () {
    return view('blog');
});
Route::get('/clanak', function () {
    return view('clanak', [
        'naslov'     => 'Uvod u Laravel',
        'sadrzaj'    => 'Laravel je najpopularniji PHP framework...',
        'objavljen'  => true,
        'komentara'  => 0,
        'autor'      => 'Ana Horvat',
    ]);
});
Route::get('/blog', function () {
    $clanci = [
        ['id' => 1, 'naslov' => 'Uvod u Laravel',   'kategorija' => 'PHP',    'ocjena' => 5],
        ['id' => 2, 'naslov' => 'Baze podataka',     'kategorija' => 'SQL',    'ocjena' => 4],
        ['id' => 3, 'naslov' => 'Blade templating',  'kategorija' => 'PHP',    'ocjena' => 5],
        ['id' => 4, 'naslov' => 'CSS Grid',          'kategorija' => 'CSS',    'ocjena' => 3],
        ['id' => 5, 'naslov' => 'JavaScript osnove', 'kategorija' => 'JS',     'ocjena' => 4],
    ];

    return view('blog', compact('clanci'));
    // compact('clanci') == ['clanci' => $clanci]
});
Route::get('/o-nama', function () {
    return view('o-nama', [
        'tim' => [
            ['ime' => 'Ana Horvat',  'uloga' => 'Voditeljica projekta'],
            ['ime' => 'Marko Babić', 'uloga' => 'Backend developer'],
            ['ime' => 'Petra Kovač', 'uloga' => 'Frontend developer'],
        ]
    ]);
});



?>