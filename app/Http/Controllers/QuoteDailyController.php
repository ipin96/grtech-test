<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class QuoteDailyController extends Controller
{
    public function index() {
        return Inertia::render('quotes/Index', []);
    }
}
