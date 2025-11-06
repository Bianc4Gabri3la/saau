<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(Request $request){
        $q = Animal::query()->available();

        if($request->filled('q')){
            $term = $request->string('q');
            $q->where(function($w) use ($term){
                $w->where('name','like',"%{$term}%")
                  ->orWhere('city','like',"%{$term}%")
                  ->orWhere('breed','like',"%{$term}%");
            });
        }
        foreach(['species','size','sex'] as $f){
            if($request->filled($f)) $q->where($f,$request->get($f));
        }

        $animals = $q->orderBy('posted_at','desc')->paginate(12);
        return view('animals.index', compact('animals'));
    }

    public function show(Animal $animal){
        abort_unless($animal->status === 'available' || auth()->check(), 404);
        return view('animals.show', compact('animal'));
    }
}
