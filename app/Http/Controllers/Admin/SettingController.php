<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    // Afficher la page des paramètres de l'administration.
    public function index()
    {
        return view('admin.settings.index');
    }
}
