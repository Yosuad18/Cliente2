<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class PetController extends Controller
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
        $pets = $this->fetchDataFromApi($url . '/v1/pet');

        return view('pet.index', compact('pets'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $shop = $this->fetchDataFromApi($url . '/v1/shop');
       
        return view('pet.create', compact('shop'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|string|max:255',
            'shop_id' => 'nullable|integer',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('imagen');
        unset($validated['imagen']);

        $url = env('URL_SERVER_API');
        if ($file) {
            $response = Http::attach(
                'imagen',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($url . '/v1/pet', $validated);
        } else {
            $response = Http::post($url . '/v1/pet', $validated);
        }
        if (!$response->successful()) {
            return back()->withInput()->withErrors(
                $response->json('errors') ?: ['api' => 'No se pudo crear el pet. Revisa los datos e inténtalo nuevamente.']
            );
        }

        return redirect()->route('pet.index')->with('success', 'pet creado correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $pet = $this->fetchDataFromApi($url . '/v1/pet/' . $id);

        return view('pet.show', compact('pet'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $pet = $this->fetchDataFromApi($url . '/v1/pet/' . $id);
        $shop = $this->fetchDataFromApi($url . '/v1/shop');
        
        return view('pet.edit', compact('pet', 'shop'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|string|max:255',          
            'shop_id' => 'nullable|integer',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/pet/' . $id, $request->only([
            'nombre',
            'edad',
            'shop_id',
        ]))->throw();

        return redirect()->route('pet.index')->with('success', 'pet actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        $response = Http::delete($url . '/v1/pet/' . $id);

        if ($response->status() === 404) {
            return redirect()->route('pet.index')
                ->with('error', 'El pet no existe o ya fue eliminado.');
        }

        $response->throw();

        return redirect()->route('pet.index')->with('success', 'pet eliminado correctamente.');
    }
}
