<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;

class DestinationController extends Controller
{
    // عرض جميع الوجهات السياحية مع إمكانية البحث والتصفية
    public function index(Request $request)
    {
        $query = Destination::with('governorate');

        if ($request->has('governorate_id')) {
            $query->where('governorate_id', $request->governorate_id);
        }

        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $destinations = $query->get();

        return response()->json([
            'data' => $destinations,
            'count' => $destinations->count()
        ]);
    }

    // عرض تفاصيل وجهة سياحية واحدة
    public function show($id)
    {
        $destination = Destination::with('governorate')
            ->findOrFail($id);

        return view('destinations.show', [
            'destination' => $destination
        ]);
    }
}

