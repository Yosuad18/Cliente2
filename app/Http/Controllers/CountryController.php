<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    private function fetchDataFromApi(string $url): array
    {
        $response = Http::get($url);
        $response->throw();

        $data = $response->json();
        return is_array($data) ? $data : [];
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $countries = $this->fetchDataFromApi($url . '/v1/country');

        return view('country.index', compact('countries'));
    }

    public function create()
    {
        return view('country.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pais'     => 'sometimes|required|string|max:150',
            'ciudad' => 'sometimes|required|string|max:150',
        ]);
        $url = env('URL_SERVER_API');
        Http::post(rtrim($url, '/') . '/v1/country', $request->only([
            'pais',
            'ciudad',
        ]))->throw();

        return redirect()->route('country.index')->with('success', 'tienda creada correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $country= $this->fetchDataFromApi($url . '/v1/country/' . $id);

        return view('country.show', compact('country'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $country = $this->fetchDataFromApi($url . '/v1/country/' . $id);
        
        return view('country.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pais' => 'sometimes|required|string|max:150',
            'ciudad' => 'sometimes|required|string|max:150',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/country/' . $id, $request->only([
            'pais',
            'ciudad',
        ]))->throw();

        return redirect()->route('country.index')->with('success', 'tienda actualizada correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/v1/country/' . $id)->throw();

        return redirect()->route('country.index')->with('success', 'tienda eliminada correctamente.');
    }
}
