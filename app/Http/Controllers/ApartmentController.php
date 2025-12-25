<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ApartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Apartment::with(['images', 'owner'])
            ->available()
            ->filter($request->all());

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $apartments = $query->paginate(10);

        return response()->json($apartments);
    }

    public function show($id)
    {
        $apartment = Apartment::with(['images', 'owner', 'reviews.tenant'])
            ->findOrFail($id);

        return response()->json($apartment);
    }

    public function store(Request $request)
    {
        if (Auth::user()->user_type !== 'owner') {
            return response()->json(['error' => 'Only owners can create apartments'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'governorate' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area' => 'required|numeric|min:0',
            'max_guests' => 'required|integer|min:1',
            'amenities' => 'required|array',
            'images' => 'required|array|min:1',
            'images.*' => 'image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apartment = Apartment::create([
            'owner_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'governorate' => $request->governorate,
            'city' => $request->city,
            'address' => $request->address,
            'price_per_night' => $request->price_per_night,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'area' => $request->area,
            'max_guests' => $request->max_guests,
            'amenities' => $request->amenities,
        ]);

        // Upload images
        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('apartments', 'public');
            $apartment->images()->create([
                'image_url' => $path,
                'is_primary' => $index === 0,
            ]);
        }

        return response()->json([
            'message' => 'Apartment created successfully',
            'apartment' => $apartment->load('images'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $apartment = Apartment::findOrFail($id);

        if ($apartment->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:200',
            'description' => 'sometimes|string',
            'governorate' => 'sometimes|string|max:100',
            'city' => 'sometimes|string|max:100',
            'address' => 'sometimes|string',
            'price_per_night' => 'sometimes|numeric|min:0',
            'bedrooms' => 'sometimes|integer|min:0',
            'bathrooms' => 'sometimes|integer|min:0',
            'area' => 'sometimes|numeric|min:0',
            'max_guests' => 'sometimes|integer|min:1',
            'amenities' => 'sometimes|array',
            'status' => 'sometimes|in:available,unavailable',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apartment->update($request->all());

        return response()->json([
            'message' => 'Apartment updated successfully',
            'apartment' => $apartment,
        ]);
    }

    public function destroy($id)
    {
        $apartment = Apartment::findOrFail($id);

        if ($apartment->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $apartment->delete();

        return response()->json(['message' => 'Apartment deleted successfully']);
    }

    public function myApartments()
    {
        $apartments = Apartment::where('owner_id', Auth::id())
            ->with('images')
            ->paginate(10);

        return response()->json($apartments);
    }
}
