<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\CityRoute;
use App\Models\Landmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


// ქეშირებისთვის 
use Illuminate\Support\Facades\Cache;

$apiKey = config('services.google.maps_api_key');  // <- ეს დაამატე

$getCoords = function ($placeId) use ($apiKey) {
    if (!$placeId) {
        return null;
    }

    return Cache::remember("place_coords_{$placeId}", now()->addDays(30), function () use ($placeId, $apiKey) {
        $response = Http::get("https://maps.googleapis.com/maps/api/place/details/json", [
            'place_id' => $placeId,
            'key'      => $apiKey,
            'fields'   => 'geometry'
        ]);

        $data = $response->json();

        if (isset($data['result']['geometry']['location'])) {
            return [
                'lat' => $data['result']['geometry']['location']['lat'],
                'lng' => $data['result']['geometry']['location']['lng'],
            ];
        }

        return null;
    });
};







class CityRouteController extends Controller
{
    // ========== ADMIN ==========

    public function index()
    {
        $routes = CityRoute::with(['fromCity', 'toCity', 'landmarks'])->get();
        return view('city_routes.index', compact('routes'));
    }

    public function create()
    {
        $cities = City::all();
        $landmarks = Landmark::all();
        return view('city_routes.create', compact('cities', 'landmarks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'city_from'   => 'required|different:city_to|exists:cities,id',
            'city_to'     => 'required|exists:cities,id',
            'travel_time' => 'nullable|integer',
            'landmarks'   => 'array',
            'landmarks.*' => 'exists:landmarks,id',
        ]);

        $route = CityRoute::create($data);

        if (!empty($request->landmarks)) {
            $route->landmarks()->sync($request->landmarks);
        }

        return redirect()->route('city-routes.index')->with('success', 'მარშრუტი დაემატა');
    }

    public function edit(CityRoute $cityRoute)
    {
        $cities = City::all();
        $landmarks = Landmark::all();
        return view('city_routes.edit', compact('cityRoute', 'cities', 'landmarks'));
    }

    public function update(Request $request, CityRoute $cityRoute)
    {
        $data = $request->validate([
            'city_from'   => 'required|different:city_to|exists:cities,id',
            'city_to'     => 'required|exists:cities,id',
            'travel_time' => 'nullable|integer',
            'landmarks'   => 'array',
            'landmarks.*' => 'exists:landmarks,id',
        ]);

        $cityRoute->update($data);
        $cityRoute->landmarks()->sync($request->landmarks ?? []);

        return redirect()->route('city-routes.index')->with('success', 'მარშრუტი განახლდა წარმატებით');
    }

    public function destroy(CityRoute $cityRoute)
    {
        $cityRoute->delete();
        return redirect()->route('city-routes.index')->with('success', 'მარშრუტი წაიშალა');
    }

    public function show(CityRoute $cityRoute)
    {
        $cityRoute->load(['fromCity', 'toCity', 'landmarks']);

        $apiKey = config('services.google.maps_api_key');

        $getCoords = function ($placeId) use ($apiKey) {
            if (!$placeId) return null;

            $response = Http::get("https://maps.googleapis.com/maps/api/place/details/json", [
                'place_id' => $placeId,
                'key'      => $apiKey,
                'fields'   => 'geometry'
            ]);

            $data = $response->json();

            if (isset($data['result']['geometry']['location'])) {
                return [
                    'lat' => $data['result']['geometry']['location']['lat'],
                    'lng' => $data['result']['geometry']['location']['lng'],
                ];
            }
            return null;
        };

        $coordinates = [];

        if ($cityRoute->fromCity->google_place_id) {
            $coords = $getCoords($cityRoute->fromCity->google_place_id);
            if ($coords) {
                $coords['name'] = $cityRoute->fromCity->name;
                $coordinates[] = $coords;
            }
        }

        foreach ($cityRoute->landmarks as $landmark) {
            if ($landmark->google_place_id) {
                $coords = $getCoords($landmark->google_place_id);
                if ($coords) {
                    $coords['name'] = $landmark->name;
                    $coords['travel_time'] = $landmark->travel_time ?? 0;
                    $coordinates[] = $coords;
                }
            }
        }

        if ($cityRoute->toCity->google_place_id) {
            $coords = $getCoords($cityRoute->toCity->google_place_id);
            if ($coords) {
                $coords['name'] = $cityRoute->toCity->name;
                $coordinates[] = $coords;
            }
        }

        return view('city_routes.show', [
            'cityRoute'   => $cityRoute,
            'coordinates' => $coordinates,
        ]);
    }

    // ========== PUBLIC ==========

    public function publicIndex()
    {
        $routes = CityRoute::with(['fromCity', 'toCity'])->get();
        return view('city_routes.public_index', compact('routes'));
    }

    public function publicShow(CityRoute $cityRoute)
    {
        $cityRoute->load(['fromCity', 'toCity', 'landmarks']);

        $apiKey = config('services.google.maps_api_key');

        $getCoords = function ($placeId) use ($apiKey) {
            if (!$placeId) return null;

            $response = Http::get("https://maps.googleapis.com/maps/api/place/details/json", [
                'place_id' => $placeId,
                'key'      => $apiKey,
                'fields'   => 'geometry'
            ]);

            $data = $response->json();

            if (isset($data['result']['geometry']['location'])) {
                return [
                    'lat' => $data['result']['geometry']['location']['lat'],
                    'lng' => $data['result']['geometry']['location']['lng'],
                ];
            }
            return null;
        };

        $coordinates = [];

        if ($cityRoute->fromCity->google_place_id) {
            $coords = $getCoords($cityRoute->fromCity->google_place_id);
            if ($coords) {
                $coords['name'] = $cityRoute->fromCity->name;
                $coordinates[] = $coords;
            }
        }

        foreach ($cityRoute->landmarks as $landmark) {
            if ($landmark->google_place_id) {
                $coords = $getCoords($landmark->google_place_id);
                if ($coords) {
                    $coords['name'] = $landmark->name;
                    $coords['travel_time'] = $landmark->travel_time ?? 0;
                    $coordinates[] = $coords;
                }
            }
        }

        if ($cityRoute->toCity->google_place_id) {
            $coords = $getCoords($cityRoute->toCity->google_place_id);
            if ($coords) {
                $coords['name'] = $cityRoute->toCity->name;
                $coordinates[] = $coords;
            }
        }

        return view('city_routes.public_show', [
            'cityRoute'   => $cityRoute,
            'coordinates' => $coordinates,
        ]);
        
    }
    
}





