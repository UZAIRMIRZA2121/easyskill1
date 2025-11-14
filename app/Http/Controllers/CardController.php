<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    public function show()
    {
        $themes = [
            'studens-asset/card-background/wooden.jpg',
            'studens-asset/card-background/light.jpg',
        
        ];
    
        return view('admin.students.card.index', [
            'name' => 'John Doe',
            'amount' => 250,
            'defaultImage' => 'studens-asset/card-background/wooden.jpg',
            'themes' => $themes
        ]);
    }
    
}
