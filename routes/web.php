<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $skills = [

        'Laravel',
        'PHP',
        'JavaScript',
        'Tailwind CSS',
        'HTML',
        'CSS',
        'Git',
        'GitHub'

    ];

    return view('home', compact('skills'));
});