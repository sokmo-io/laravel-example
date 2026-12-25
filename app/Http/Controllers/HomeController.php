<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('home', [
            'secure' => $request->secure(),
            'greeting' => $this->greeting(),
            'php' => PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION,
        ]);
    }

    /** The row that the migration wrote, or null when the database does not answer. */
    private function greeting(): ?string
    {
        try {
            return DB::table('greetings')->value('text');
        } catch (Throwable $error) {
            report($error);

            return null;
        }
    }
}
