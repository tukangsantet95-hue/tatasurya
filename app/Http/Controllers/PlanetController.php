<?php

namespace App\Http\Controllers;

use App\Models\Planet;
use Illuminate\Http\Request;

class PlanetController extends Controller
{
    /**
     * Menampilkan daftar semua planet
     */
    public function index()
    {
        $planets = Planet::orderBy('position')->get();
        return view('planets.index', ['planets' => $planets]);
    }

    /**
     * Menampilkan detail planet tertentu
     */
    public function show(Planet $planet)
    {
        return view('planets.show', ['planet' => $planet]);
    }

    /**
     * Menampilkan pandangan interaktif sistem tata surya
     */
    public function interactive()
    {
        $planets = Planet::orderBy('position')->get();
        return view('planets.interactive', ['planets' => $planets]);
    }
}
