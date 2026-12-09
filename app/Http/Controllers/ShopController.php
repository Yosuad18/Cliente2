<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class ShopController extends Controller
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
        $shops = $this->fetchDataFromApi($url . '/v1/shop');

        return view('shop.index', compact('shops'));
    }

    public function create()
    {
        return view('shop.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lugar'     => 'sometimes|required|string|max:150',
            'direccion' => 'sometimes|required|string|max:150',
        ]);
        $url = env('URL_SERVER_API');
        Http::post(rtrim($url, '/') . '/v1/shop', $request->only([
            'lugar',
            'direccion',
        ]))->throw();

        return redirect()->route('shop.index')->with('success', 'tienda creada correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $shop= $this->fetchDataFromApi($url . '/v1/shop/' . $id);

        return view('shop.show', compact('shop'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $shop = $this->fetchDataFromApi($url . '/v1/shop/' . $id);
        
        return view('shop.edit', compact('shop'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'lugar' => 'sometimes|required|string|max:150',
            'direccion' => 'sometimes|required|string|max:150',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/shop/' . $id, $request->only([
            'lugar',
            'direccion',
        ]))->throw();

        return redirect()->route('shop.index')->with('success', 'tienda actualizada correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/v1/shop/' . $id)->throw();

        return redirect()->route('shop.index')->with('success', 'tienda eliminada correctamente.');
    }
}
