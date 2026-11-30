<?php

namespace App\Http\Controllers;

use App\Support\DatabaseScenario;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Publieke homepage van SmilePro met mondzorg-diensten.
 */
class HomeController extends Controller
{
    /**
     * Toon de homepage. Bij een databasefout blijft de pagina bereikbaar zonder diensten.
     */
    public function __invoke(Request $request): View
    {
        $databasefout = false;

        try {
            // Lees homepage-diensten; demo-scenario kan hier een fout forceren.
            $mondzorg = DatabaseScenario::read($request, fn (Connection $connection) => $connection
                ->table('homepage_services')->orderBy('id')->get(['title', 'description']));
        } catch (QueryException $exception) {
            report($exception);
            $databasefout = true;
            $mondzorg = collect();
        }

        return view('home', compact('mondzorg', 'databasefout'));
    }
}
