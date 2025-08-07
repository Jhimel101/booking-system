<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Support\Facades\Log;


class ServiceController extends Controller
{
    public function index()
    {

        return response()->json(['test' => 'success', 'services' => Service::all()]);
    }

    public function show(Service $service)
    {
        return response()->json($service);
    }

    public function store(StoreServiceRequest $request)
    {

        $service = Service::create($request->validated());

        return response()->json($service, 201);
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {

        $service->update($request->validated());

        return response()->json($service);
    }

    public function destroy(Service $service)
    {

        $service->delete();

        return response()->json(null, 204);
    }
}
