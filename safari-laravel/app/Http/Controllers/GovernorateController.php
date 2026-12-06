<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Governorate;

class GovernorateController extends Controller
{
   public function index()
{
    $governorates = Governorate::with('destinations')->get();

    return view('governorates.index', [
        'governorates' => $governorates
    ]);
 }
}