<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class FigtherController extends Controller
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
        $figthers = $this->fetchDataFromApi($url . '/v1/figther');

        return view('figther.index', compact('figthers'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $countries = $this->fetchDataFromApi($url . '/v1/country');
       
        return view('figther.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'country_id' => 'nullable|integer',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('imagen');
        $url = env('URL_SERVER_API');
        Http::attach(
            'imagen',
            file_get_contents($file->getRealPath()),
            $file->getClientOriginalName()
        )->post(rtrim($url, '/') . '/v1/figther', $request->only([
            'nombre',
            'categoria',
            'country_id',
        ]))->throw();

        return redirect()->route('figther.index')->with('success', 'figther creado correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $figther = $this->fetchDataFromApi($url . '/v1/figther/' . $id);

        return view('figther.show', compact('figther'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $figther = $this->fetchDataFromApi($url . '/v1/figther/' . $id);
        $figther = $this->fetchDataFromApi($url . '/v1/figther');
        
        return view('figther.edit', compact('figther', 'figther'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',          
            'figther_id' => 'nullable|integer',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/figther/' . $id, $request->only([
            'nombre',
            'categoria',
            'figther_id',
        ]))->throw();

        return redirect()->route('figther.index')->with('success', 'figther actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        $response = Http::delete($url . '/v1/figther/' . $id);

        if ($response->status() === 404) {
            return redirect()->route('figther.index')
                ->with('error', 'El figther no existe o ya fue eliminado.');
        }

        $response->throw();

        return redirect()->route('figther.index')->with('success', 'figther eliminado correctamente.');
    }
}
