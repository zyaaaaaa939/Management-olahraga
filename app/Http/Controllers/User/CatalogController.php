<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AlatOlahraga;

class CatalogController extends Controller
{
    public function index() {
        $items = AlatOlahraga::tersedia()->latest()->paginate(12);
        return view('user.catalog', compact('items'));
    }
}
