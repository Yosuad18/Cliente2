<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class RecordController extends Controller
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
        $record = $this->fetchDataFromApi($url . '/v1/record');

        return view('record.index', compact('records'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $figthers = $this->fetchDataFromApi($url . '/v1/figther');
       
        return view('record.create', compact('figthers'));
    }

    public function store(Request $request)
    {      
        $request->validate([
            'ganadas' => 'required|string|max:255',
            'perdidas' => 'required|string|max:255',
            'figther_id' => 'required|integer',
        ]);
        $url = env('URL_SERVER_API');
        Http::post(rtrim($url, '/') . '/v1/record', $request->only([
            'ganadas',
            'perdidas',
            'figther_id',
        ]))->throw();

        return redirect()->route('record.index')->with('success', 'record creada correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $record = $this->fetchDataFromApi($url . '/v1/record/' . $id);

        return view('record.show', compact('records'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $record = $this->fetchDataFromApi($url . '/v1/record/' . $id);
        $records = $this->fetchDataFromApi($url . '/v1/record');
        
        return view('record.edit', compact('record', 'records'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ganadas' => 'required|string|max:255',
            'perdidas' => 'required|string|max:255',
            'record_id' => 'nullable|integer',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/record/' . $id, $request->only([
            'ganadas',
            'perdidas',
            'record_id',
        ]))->throw();

        return redirect()->route('record.index')->with('success', 'record actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        $response = Http::delete($url . '/v1/record/' . $id);

        if ($response->status() === 404) {
            return redirect()->route('record.index')
                ->with('error', 'El record no existe o ya fue eliminado.');
        }

        $response->throw();

        return redirect()->route('record.index')->with('success', 'record eliminado correctamente.');
    }
}
