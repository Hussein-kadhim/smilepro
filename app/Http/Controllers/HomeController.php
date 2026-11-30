<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $demoBeschikbaar = app()->environment('local');
        $toonUnhappy = $demoBeschikbaar && $request->query('demo') === 'unhappy';
        $databasefout = false;

        try {
            $verbinding = $toonUnhappy
                ? DB::connectUsing('homepage_demo', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''])
                : DB::connection();

            $mondzorg = $verbinding->table('homepage_services')->orderBy('id')->get(['title', 'description']);
        } catch (QueryException $exception) {
            report($exception);
            $databasefout = true;
            $mondzorg = collect();
        } finally {
            if ($toonUnhappy) {
                DB::purge('homepage_demo');
            }
        }

        return view('home', compact('mondzorg', 'demoBeschikbaar', 'toonUnhappy', 'databasefout'));
    }
}
