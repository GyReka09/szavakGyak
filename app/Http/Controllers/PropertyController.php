<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::with('category')->get();
        return response()->json($properties);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $property = Property::create([
            'category_id' => $request->category_id,
            'description' => $request->description,
            'date' => $request->date,
            'loan_free' => $request->loan_free,
            'price' => $request->price,
            'pictureUrl' => $request->pictureUrl
        ]);
        return response()->json($property);
    }

    /**
     * Display the specified resource.
     */
    public function filter($category)
    {
        $properties = Property::where('category_id', $category)->get();
        return response()->json($properties);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Property::find($id)->delete();
    }
}
