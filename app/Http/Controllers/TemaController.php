<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemaController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $user->update(['tema' => $user->tema === 'dark' ? 'light' : 'dark']);

        return back();
    }
}
