<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class EmployerController extends Controller
{
    /**
     * Redirect legacy employer route to the HR dashboard.
     */
    public function dashboard(): RedirectResponse
    {
        return redirect()->route('hr.dashboard');
    }
}
