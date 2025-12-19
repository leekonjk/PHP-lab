<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Show the cars form
     */
    public function index()
    {
        return view('cars.index');
    }

    /**
     * Store a new car
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_name' => 'required|string|max:255',
            'car_category' => 'required|string|max:255',
        ]);

        $car = Car::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Car added successfully!',
            'car' => $car
        ]);
    }

    /**
     * Get cars by category
     */
    public function getByCategory(Request $request)
    {
        $category = $request->input('category');

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category is required'
            ], 400);
        }

        $cars = Car::where('car_category', $category)->get();

        return response()->json([
            'success' => true,
            'cars' => $cars
        ]);
    }
}
