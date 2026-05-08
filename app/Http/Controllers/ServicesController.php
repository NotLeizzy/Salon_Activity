<?php

namespace App\Http\Controllers;
use App\Models\Services;
use Illuminate\Http\Request;
namespace App\Http\Controllers;

use App\Models\Services;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Services::all();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required',
            'price' => 'required|numeric',
            'duration' => 'required',
            'description' => 'nullable',
        ]);

        Services::create($request->all());

        return back()->with('success', 'Service added successfully');
    }

    public function update(Request $request, Services $service)
    {
        $service->update($request->all());

        return back()->with('success', 'Service updated');
    }

    public function destroy(Services $service)
    {
        $service->delete();

        return back()->with('success', 'Service deleted');
    }
}