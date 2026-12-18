<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SommeController extends Controller
{
    public function show(int $x, int $y): View
    {
        return view('somme', [
            'x' => $x,
            'y' => $y,
            'somme' => $x + $y,
        ]);
    }
}
