<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Property;

Route::get('/properties', function(Request $request) {
    $properties = Property::where('status','approved')->get(['id','title','location','price','type']);
    return response()->json($properties);
});
