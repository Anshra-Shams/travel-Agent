<x-admin-layout title="Documents">

    @php
        $editId = old('edit_id') ? (int) old('edit_id') : null;
        $isEditError = $editId !== null;
        $editItem = $editId ? $requirements->firstWhere('id', $editId) : null;

        $editData = $editItem ? [
            'id' => $editItem->id,
            'name' => old('name', $editItem->name),
            'category' => old('category', $editItem->category),
            'service_type_id' => old('service_type_id', $editItem->service_type_id ?? ''),
            'is_mandatory' => old('is_mandatory', $editItem->is_mandatory),
            'description' => old('description', $editItem->description),
            'original_filename' => $editItem->original_filename,
            'status' => old('status', $editItem->status),
        ] : null;
    @endphp

    <div
        x-data="{
            showAddModal: @js($errors->any() && !$isEditError),
            editForm: @js($editData),

            openEdit(item) {
                this.editForm = { ...item };
            },

            closeEdit() {
                this.editForm = null;
            }
        }"
        class="p-4 sm:p-6"
    >

        {{-- Page Header --}}
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Document Checklist & Requirements
                </h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Manage required documents for Visa, Umrah/Hajj, Flights and Hotels.
                </p>
            </div>

            <button
                type="button"
                @click="showAddModal = true"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Add Requirement
            </button>

        </div>

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('documents.index') }}" class="mb-5 flex flex-wrap items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search document name or notes..."
                class="min-w-[200px] flex-1 rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
            >

            <select
                name="category"
                class="rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
            >
                <option value="">All Categories</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" @selected(request('category') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button
                type="submit"
                class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900"
            >
                Filter
            </button>

            @if(request()->filled('search') || request()->filled('category'))
                <a
                    href="{{ route('documents.index') }}"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    Reset
                </a>
            @endif
        </form>

        {{-- Success Alert --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Requirements Grid --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

            @forelse($requirements as $item)

                @php
                    $categoryColors = [
                        'visa' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                        'umrah_hajj' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        'flight' => 'bg-sky-50 text-sky-700 ring-sky-200',
                        'hotel' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        'general' => 'bg-slate-100 text-slate-700 ring-slate-200',
                    ];
                    $badgeClass = $categoryColors[$item->category] ?? $categoryColors['general'];
                @endphp

                <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">

                    {{-- Card Header --}}
                    <div class="flex items-start justify-between gap-2 border-b border-slate-100 p-4">

                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-slate-900">
                                {{ $item->name }}
                            </h2>

                            <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $badgeClass }}">
                                    {{ $item->categoryLabel() }}
                                </span>

                                @if($item->is_mandatory)
                                    <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">
                                        Mandatory
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                                        Optional
                                    </span>
                                @endif
                            </div>
                        </div>

                        <form method="POST" action="{{ route('document-requirements.toggle', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                title="Click to toggle status"
                                class="inline-flex flex-shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset transition {{ $item->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 ring-slate-200 hover:bg-slate-200' }}"
                            >
                                <span class="h-1.5 w-1.5 rounded-full {{ $item->status === 'active' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ $item->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>

                    </div>

                    {{-- Card Body --}}
                    <div class="flex-1 space-y-2 p-4 text-sm">

                        @if($item->serviceType)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Service</span>
                                <span class="font-semibold text-slate-800">{{ $item->serviceType->name }}</span>
                            </div>
                        @endif

                        @if($item->description)
                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $item->description }}
                            </p>
                        @else
                            <p class="text-slate-400 italic">No instructions added.</p>
                        @endif

                        @if($item->file_path)
                            <div class="pt-1">
                                <a
                                    href="{{ route('document-requirements.download', $item) }}"
                                    class="inline-flex max-w-full items-center gap-1.5 rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-200 transition hover:bg-sky-100"
                                >
                                    <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                                    </svg>
                                    <span class="truncate">{{ $item->original_filename ?? 'Download File' }}</span>
                                </a>
                            </div>
                        @endif

                    </div>

                    {{-- Card Actions --}}
                    <div class="flex items-center gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-2.5">

                        <button
                            type="button"
                            @click="openEdit({
                                id: {{ $item->id }},
                                name: @js($item->name),
                                category: @js($item->category),
                                service_type_id: @js($item->service_type_id ?? ''),
                                is_mandatory: @js((bool) $item->is_mandatory),
                                description: @js($item->description),
                                original_filename: @js($item->original_filename),
                                status: @js($item->status)
                            })"
                            class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                        >
                            Edit
                        </button>

                        <form
                            method="POST"
                            action="{{ route('document-requirements.destroy', $item) }}"
                            onsubmit="return confirm('Delete &quot;{{ $item->name }}&quot;?');"
                            class="flex-1"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-rose-600 transition hover:border-rose-200 hover:bg-rose-50"
                            >
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sky-50 text-2xl">
                        📄
                    </div>
                    <h2 class="mt-3 text-lg font-semibold text-slate-800">
                        No document requirements found
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Add checklist items like Passport, CNIC, Photos, Polio Card, or Hotel Voucher.
                    </p>
                    <button
                        type="button"
                        @click="showAddModal = true"
                        class="mt-4 inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700"
                    >
                        + Add Requirement
                    </button>
                </div>

            @endforelse

        </div>


        {{-- ADD REQUIREMENT MODAL --}}
        <div
            x-show="showAddModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
        >
            <div
                @click.outside="showAddModal = false"
                class="w-full max-w-lg rounded-2xl bg-white shadow-xl"
            >
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-bold text-slate-900">Add Document Requirement</h2>
                    <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-slate-600">
                        ✕
                    </button>
                </div>

                <form method="POST" action="{{ route('document-requirements.store') }}" enctype="multipart/form-data" class="space-y-4 p-5">
                    @csrf

                    @if($errors->any() && !$isEditError)
                        <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Document Name *</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="e.g. Original Passport (6 months validity)"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Category *</label>
                            <select
                                name="category"
                                required
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" @selected(old('category', 'visa') === $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Related Service (Optional)</label>
                            <select
                                name="service_type_id"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                                <option value="">Any / General</option>
                                @foreach($serviceTypes as $svc)
                                    <option value="{{ $svc->id }}" @selected(old('service_type_id') == $svc->id)>
                                        {{ $svc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Status *</label>
                            <select
                                name="status"
                                required
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                                <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                                <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                            </select>
                        </div>

                        <div class="flex items-end pb-2">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_mandatory"
                                    value="1"
                                    @checked(old('is_mandatory', true))
                                    class="rounded border-slate-300 text-sky-600 focus:ring-sky-500"
                                >
                                Mandatory Document
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Instructions / Notes</label>
                        <textarea
                            name="description"
                            rows="2"
                            placeholder="Optional instructions (e.g. White background, clear color scan)..."
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Upload Document / Sample (Optional)</label>
                        <input
                            type="file"
                            name="document_file"
                            accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                            class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-sky-700 hover:file:bg-sky-100"
                        >
                        <p class="mt-1 text-xs text-slate-400">PDF, JPG, PNG, WEBP, DOC/DOCX (max 5 MB)</p>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button
                            type="button"
                            @click="showAddModal = false"
                            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
                        >
                            Save Requirement
                        </button>
                    </div>
                </form>
            </div>
        </div>


        {{-- EDIT REQUIREMENT MODAL --}}
        <div
            x-show="editForm !== null"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
        >
            <div
                @click.outside="closeEdit()"
                class="w-full max-w-lg rounded-2xl bg-white shadow-xl"
            >
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-bold text-slate-900">Edit Document Requirement</h2>
                    <button type="button" @click="closeEdit()" class="text-slate-400 hover:text-slate-600">
                        ✕
                    </button>
                </div>

                <form
                    method="POST"
                    :action="'{{ url('/document-requirements') }}/' + (editForm ? editForm.id : '')"
                    enctype="multipart/form-data"
                    class="space-y-4 p-5"
                >
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="edit_id" :value="editForm ? editForm.id : ''">

                    @if($errors->any() && $isEditError)
                        <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <template x-if="editForm">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Document Name *</label>
                                <input
                                    type="text"
                                    name="name"
                                    x-model="editForm.name"
                                    required
                                    class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Category *</label>
                                    <select
                                        name="category"
                                        x-model="editForm.category"
                                        required
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                        @foreach($categories as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Related Service (Optional)</label>
                                    <select
                                        name="service_type_id"
                                        x-model="editForm.service_type_id"
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                        <option value="">Any / General</option>
                                        @foreach($serviceTypes as $svc)
                                            <option value="{{ $svc->id }}">{{ $svc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Status *</label>
                                    <select
                                        name="status"
                                        x-model="editForm.status"
                                        required
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>

                                <div class="flex items-end pb-2">
                                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            name="is_mandatory"
                                            value="1"
                                            x-model="editForm.is_mandatory"
                                            class="rounded border-slate-300 text-sky-600 focus:ring-sky-500"
                                        >
                                        Mandatory Document
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700">Instructions / Notes</label>
                                <textarea
                                    name="description"
                                    rows="2"
                                    x-model="editForm.description"
                                    class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700">Upload / Replace Document</label>
                                <template x-if="editForm.original_filename">
                                    <div class="mt-1 mb-2 flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-700">
                                        <span class="truncate font-medium" x-text="'Current: ' + editForm.original_filename"></span>
                                        <label class="ml-3 inline-flex items-center gap-1.5 text-rose-600 cursor-pointer flex-shrink-0">
                                            <input type="checkbox" name="remove_file" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                            Remove
                                        </label>
                                    </div>
                                </template>
                                <input
                                    type="file"
                                    name="document_file"
                                    accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                    class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-sky-700 hover:file:bg-sky-100"
                                >
                                <p class="mt-1 text-xs text-slate-400">PDF, JPG, PNG, WEBP, DOC/DOCX (max 5 MB)</p>
                            </div>
                        </div>
                    </template>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button
                            type="button"
                            @click="closeEdit()"
                            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
                        >
                            Update Requirement
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-admin-layout>
