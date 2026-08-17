<?php

namespace App\Http\Controllers;

use App\Mail\NovaPrijava;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PrijavaController extends Controller
{
    public function store(Request $request)
    {
        $podaci = $request->validate([
            'child_name' => 'required|string|max:255',
            'age' => 'required|integer|between:4,10',
            'swimming_level' => 'required|in:Plivač,Neplivač',
            'appointment' => 'required|string',
            'parent_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
        ]);

        Mail::to('andrijaracic03@gmail.com')
            ->send(new NovaPrijava($podaci));

        return 'Prijava je uspešno poslata!';
    }
}
