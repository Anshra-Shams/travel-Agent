<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequirement;
use App\Models\ServiceType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentRequirementController extends Controller
{
    /**
     * Display the document checklist and requirements.
     */
    public function index(Request $request): View
    {
        $query = DocumentRequirement::with('serviceType');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $requirements = $query
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('is_mandatory')
            ->orderBy('name')
            ->get();

        return view('documents.index', [
            'requirements' => $requirements,
            'categories' => DocumentRequirement::CATEGORIES,
            'serviceTypes' => ServiceType::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new document requirement.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data = array_merge($data, $this->handleFileUpload($request));

        DocumentRequirement::create($data);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document requirement added successfully.');
    }

    /**
     * Update an existing document requirement.
     */
    public function update(Request $request, DocumentRequirement $documentRequirement): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data = array_merge($data, $this->handleFileUpload($request, $documentRequirement));

        $documentRequirement->update($data);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document requirement updated successfully.');
    }

    /**
     * Download an attached sample/template document.
     */
    public function download(DocumentRequirement $documentRequirement): StreamedResponse|RedirectResponse
    {
        if (!$documentRequirement->file_path || !Storage::disk('public')->exists($documentRequirement->file_path)) {
            return redirect()
                ->route('documents.index')
                ->with('success', 'Attached file not found.');
        }

        return Storage::disk('public')->download(
            $documentRequirement->file_path,
            $documentRequirement->original_filename ?? basename($documentRequirement->file_path)
        );
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(DocumentRequirement $documentRequirement): RedirectResponse
    {
        $documentRequirement->update([
            'status' => $documentRequirement->status === 'active' ? 'inactive' : 'active',
        ]);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document requirement status updated.');
    }

    /**
     * Delete a document requirement.
     */
    public function destroy(DocumentRequirement $documentRequirement): RedirectResponse
    {
        if ($documentRequirement->file_path) {
            Storage::disk('public')->delete($documentRequirement->file_path);
        }

        $documentRequirement->delete();

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document requirement deleted.');
    }

    /**
     * Validate request input for creating or updating a document requirement.
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(DocumentRequirement::CATEGORIES))],
            'service_type_id' => ['nullable', 'exists:service_types,id'],
            'is_mandatory' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:5120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        unset($data['document_file']);
        $data['is_mandatory'] = $request->boolean('is_mandatory');
        $data['service_type_id'] = $data['service_type_id'] ?: null;

        return $data;
    }

    /**
     * Store or remove an uploaded file and return updated file columns.
     */
    private function handleFileUpload(Request $request, ?DocumentRequirement $existing = null): array
    {
        if ($request->hasFile('document_file')) {
            if ($existing?->file_path) {
                Storage::disk('public')->delete($existing->file_path);
            }

            $file = $request->file('document_file');

            return [
                'file_path' => $file->store('document-requirements', 'public'),
                'original_filename' => $file->getClientOriginalName(),
            ];
        }

        if ($existing && $request->boolean('remove_file')) {
            if ($existing->file_path) {
                Storage::disk('public')->delete($existing->file_path);
            }

            return [
                'file_path' => null,
                'original_filename' => null,
            ];
        }

        return [];
    }
}
