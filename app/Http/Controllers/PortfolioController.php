<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio home page.
     */
    public function index(): \Illuminate\View\View
    {
        return view('portfolio');
    }
}
