<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // Kirim semua data mobil (untuk Halaman Home Flutter)
    public function index()
    {
        // Ambil data mobil beserta data brand-nya
        $vehicles = Vehicle::with('brand')->get();

        $data = $vehicles->map(function ($vehicle) {
            return [
                'id' => $vehicle->id,
                'name' => $vehicle->name,
                'brand_id' => $vehicle->brand_id,
                'brand_name' => $vehicle->brand->name,
                'brand_logo' => asset('storage/' . $vehicle->brand->logo),
                'category' => $vehicle->category,
                
                'price_per_day' => $vehicle->price_per_day,
                
                'image_url' => asset('storage/' . $vehicle->image),
                'description' => $vehicle->description,
                'is_available' => $vehicle->is_available,

                // Spesifikasi lengkap
                'transmission' => $vehicle->transmission,
                'fuel' => $vehicle->fuel,
                'seats' => $vehicle->seats,
                
                'engine_capacity' => $vehicle->engine_capacity,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Kirim detail 1 mobil (untuk Halaman Detail Flutter)
    public function show($id)
    {
        $vehicle = Vehicle::with('brand')->find($id);

        if (!$vehicle) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Mobil tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $vehicle->id,
                'name' => $vehicle->name,
                'brand_id' => $vehicle->brand_id,
                'brand_name' => $vehicle->brand->name,
                'brand_logo' => asset('storage/' . $vehicle->brand->logo),
                'description' => $vehicle->description,
                
                'price_per_day' => $vehicle->price_per_day,
                
                'category' => $vehicle->category, 
                'image_url' => asset('storage/' . $vehicle->image),
                'is_available' => $vehicle->is_available,
                
                // Spesifikasi Lengkap
                'transmission' => $vehicle->transmission,
                'fuel' => $vehicle->fuel,
                'seats' => $vehicle->seats,
                
                'engine_capacity' => $vehicle->engine_capacity,
            ]
        ]);
    }
}