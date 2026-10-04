<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceComponentController extends Controller
{
    public function index(ServiceType $serviceType)
    {
        $components = $serviceType->components()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('service-components.index', compact(
            'serviceType',
            'components'
        ));
    }

    public function store(Request $request, ServiceType $serviceType)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'price_type' => ['required', 'string', 'max:50'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $validated['service_type_id'] = $serviceType->id;

        $validated['sort_order'] = $serviceType->components()->max('sort_order') + 1;

        $serviceType->components()->create($validated);

        return redirect()
            ->route('service-components.index', $serviceType)
            ->with('success', 'Service added successfully.');
    }

    public function update(
        Request $request,
        ServiceType $serviceType,
        $component
    ) {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'price_type' => ['required', 'string', 'max:50'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $serviceType->components()
            ->where('id', $component)
            ->firstOrFail()
            ->update($validated);

        return redirect()
            ->route('service-components.index', $serviceType)
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(
        ServiceType $serviceType,
        $component
    ) {
        $serviceType->components()
            ->where('id', $component)
            ->firstOrFail()
            ->delete();

        return redirect()
            ->route('service-components.index', $serviceType)
            ->with('success', 'Service deleted successfully.');
    }
}
