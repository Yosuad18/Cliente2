<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class PersonController extends Controller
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
        $person = $this->fetchDataFromApi($url . '/v1/person');

        return view('person.index', compact('person'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $pets = $this->fetchDataFromApi($url . '/v1/pet');
       
        return view('person.create', compact('pets'));
    }

    public function store(Request $request)
    {      
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
        ]);
        $url = env('URL_SERVER_API');
        Http::post(rtrim($url, '/') . '/v1/person', $request->only([
            'nombre',
            'apellido',
            'pet_id',
        ]))->throw();

        return redirect()->route('person.index')->with('success', 'person creada correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $person = $this->fetchDataFromApi($url . '/v1/person/' . $id);

        return view('person.show', compact('person'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $person = $this->fetchDataFromApi($url . '/v1/person/' . $id);
        $pets = $this->fetchDataFromApi($url . '/v1/pet');
        
        return view('person.edit', compact('person', 'pets'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'pet_id' => 'nullable|integer',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/person/' . $id, $request->only([
            'nombre',
            'apellido',
            'pet_id',
        ]))->throw();

        return redirect()->route('person.index')->with('success', 'person actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        $response = Http::delete($url . '/v1/person/' . $id);

        if ($response->status() === 404) {
            return redirect()->route('person.index')
                ->with('error', 'El person no existe o ya fue eliminado.');
        }

        $response->throw();

        return redirect()->route('person.index')->with('success', 'person eliminado correctamente.');
    }
}
