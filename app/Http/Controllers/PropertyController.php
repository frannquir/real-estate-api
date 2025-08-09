<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Property::query();
        
        // Optional filtering
        if ($request->has('property_type')) {
            $query->where('property_type', $request->property_type);
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        $properties = $query->orderBy('listing_date', 'desc')->paginate(15);
        
        return response()->json([
            'status' => 'success',
            'data' => $properties
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:50',
            'zip_code' => 'required|string|max:10',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'square_feet' => 'required|integer|min:1',
            'property_type' => ['required', Rule::in(['house', 'apartment', 'condo', 'townhouse', 'land'])],
            'status' => ['required', Rule::in(['available', 'sold', 'pending', 'off_market'])],
            'listing_date' => 'required|date'
        ]);

        $property = Property::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Property created successfully',
            'data' => $property
        ], 201);
    }

    public function show(Property $property): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $property
        ]);
    }

    public function update(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'address' => 'sometimes|string|max:255',
            'city' => 'sometimes|string|max:100',
            'state' => 'sometimes|string|max:50',
            'zip_code' => 'sometimes|string|max:10',
            'bedrooms' => 'sometimes|integer|min:0',
            'bathrooms' => 'sometimes|integer|min:0',
            'square_feet' => 'sometimes|integer|min:1',
            'property_type' => ['sometimes', Rule::in(['house', 'apartment', 'condo', 'townhouse', 'land'])],
            'status' => ['sometimes', Rule::in(['available', 'sold', 'pending', 'off_market'])],
            'listing_date' => 'sometimes|date'
        ]);

        $property->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Property updated successfully',
            'data' => $property->fresh()
        ]);
    }

    public function destroy(Property $property): JsonResponse
    {
        $property->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Property deleted successfully'
        ]);
    }
}