<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lieuxmodel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class LieuxApiController extends Controller
{
    public function index()
    {
        return Lieuxmodel::with('type')->get();
    }

    public function geojson(): JsonResponse
    {
        $features = Lieuxmodel::with('type')->get()->map->toGeoJsonFeature();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
    public function proximite(Request $request)
    {
        $data = $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $lat = $data['latitude'];
        $lng = $data['longitude'];

        // Formule de Haversine : calcule la distance en kilomètres entre le point
        // donné (lat/lng) et chaque lieu enregistré, directement en SQL.
        // 6371 = rayon moyen de la Terre en km.
        $lieux = Lieuxmodel::with('type')
            ->selectRaw('
            lieux.*,
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )) AS distance_km
        ', [$lat, $lng, $lat])
            ->orderBy('distance_km')
            ->limit(5)
            ->get();

        return response()->json($lieux);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'       => 'required|string|max:255',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'type_id'   => 'required|exists:types,id',
        ]);

        $lieu = Lieuxmodel::create($data);

        return response()->json($lieu, 201);
    }

    public function show(Lieuxmodel $lieux)
    {
        return $lieux->load('type');
    }

    public function update(Request $request, Lieuxmodel $lieux)
    {
        $data = $request->validate([
            'nom'       => 'sometimes|required|string|max:255',
            'latitude'  => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180',
            'type_id'   => 'sometimes|required|exists:types,id',
        ]);

        $lieux->update($data);

        return response()->json($lieux);
    }

    public function destroy(Lieuxmodel $lieux)
    {
        $lieux->delete();

        return response()->json(null, 204);
    }
}
