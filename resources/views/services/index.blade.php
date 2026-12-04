<x-admin-layout title="Services">

    @php
        $editTypes = collect($results)
            ->map(fn ($r) => $r['serviceType'])
            ->keyBy('id');

        $editId = old('edit_id')
            ? (int) old('edit_id')
            : null;

        $editData = ($editId !== null && isset($editTypes[$editId]))
            ? $editTypes[$editId]->only([
                'id',
                'name',
                'icon',
                'description',
                'status',
            ])
            : null;

        $isEditError = $editId !== null;

        if ($isEditError && $editData) {
            $editData['name'] = old(
                'name',
                $editData['name']
            );

            $editData['description'] = old(
                'description',
                $editData['description']
            );

            $editData['status'] = old(
                'status',
                $editData['status']
            );
        }
    @endphp

    <div
        x-data="{
            showAddModal: @js($errors->any() && !$isEditError),
            editData: @js($editData),
            editForm: null,

            init() {
                if (this.editData) {
                    this.editForm = { ...this.editData };
                }
            },

            openEdit(svc) {
                this.editData = svc;
                this.editForm = { ...svc };
            },

            closeEdit() {
                this.editForm = null;
            }
        }"
    >

        {{-- ========================================= --}}
        {{-- PAGE HEADER --}}
        {{-- ========================================= --}}

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Services
                </h1>

                <p class="mt-0.5 text-sm text-gray-500">
                    Browse travel services and manage customer requirements.
                </p>
            </div>

            <button
                type="button"
                @click="showAddModal = true"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
            >
                <svg
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 4v16m8-8H4"
                    />
                </svg>

                Add Service
            </button>

        </div>


        {{-- ========================================= --}}
        {{-- SERVICE CARDS --}}
        {{-- ========================================= --}}

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($results as $item)

                @php
                    $type = $item['serviceType'];
                    $meta = $item['colors'];
                @endphp

                <div
                    class="group relative flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md"
                >

                    {{-- ========================================= --}}
                    {{-- SERVICE HEADER --}}
                    {{-- ========================================= --}}

                    <div class="p-4 pb-3">

                        <div class="flex items-start justify-between gap-2">

                            <div class="flex min-w-0 items-center gap-3">

                                <span
                                    class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl {{ $meta['icon_bg'] }} text-2xl"
                                >
                                    {{ $type->icon }}
                                </span>

                                <div class="min-w-0">

                                    <h2 class="truncate text-lg font-bold text-gray-900">
                                        {{ $type->name }}
                                    </h2>

                                    <span
                                        class="mt-0.5 inline-flex items-center rounded-full {{ $meta['badge'] }} px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $meta['ring'] }}"
                                    >
                                        {{ $item['customerCount'] }}

                                        {{ Str::plural('customer', $item['customerCount']) }}
                                    </span>

                                </div>

                            </div>

                            @if($type->status === 'active')

                                <span class="inline-flex flex-shrink-0 items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">

                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                    Active

                                </span>

                            @else

                                <span class="inline-flex flex-shrink-0 items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 ring-1 ring-inset ring-gray-200">

                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>

                                    Inactive

                                </span>

                            @endif

                        </div>

                        @if($type->description)
                            <p class="mt-2 truncate text-sm text-gray-600" title="{{ $type->description }}">
                                {{ $type->description }}
                            </p>
                        @endif

                    </div>


                    {{-- ========================================= --}}
                    {{-- COMPONENTS & PACKAGES --}}
                    {{-- ========================================= --}}

                    <div class="space-y-2.5 px-4 pb-3">

                        {{-- Components Box --}}

                        <div class="rounded-xl border border-sky-200 bg-sky-50/60 p-3">

                            <div class="mb-2 flex items-center justify-between gap-2">

                                <div class="flex items-center gap-2.5">

                                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-sky-600 text-white shadow-sm">

                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M4 6h16M4 12h16M4 18h16"
                                            />
                                        </svg>

                                    </div>

                                    <h3 class="text-sm font-bold text-gray-900">
                                        Service Components
                                    </h3>

                                </div>

                                <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-200">
                                    Components
                                </span>

                            </div>

                            <a
                                href="{{ route('service-components.index', $type) }}"
                                class="flex w-full items-center justify-center gap-2 rounded-lg bg-sky-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-1"
                            >

                                <svg
                                    class="h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 4v16m8-8H4"
                                    />
                                </svg>

                                Manage Components

                                <svg
                                    class="ml-auto h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>

                            </a>

                        </div>


                        {{-- Packages Box --}}

                        <div class="rounded-xl border border-indigo-200 bg-indigo-50/60 p-3">

                            <div class="mb-2 flex items-center gap-2.5">

                                <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-sm">

                                    <svg
                                        class="h-4 w-4"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m-8-4l8 4m0 0v10"
                                        />
                                    </svg>

                                </div>

                                <h3 class="text-sm font-bold text-gray-900">
                                    Packages
                                </h3>

                            </div>

                            <div class="grid grid-cols-2 gap-2">

                                {{-- View Packages --}}

                                <a
                                    href="{{ route('packages.index', $type) }}"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-white px-2.5 py-2 text-sm font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200 transition hover:bg-indigo-100"
                                >

                                    <svg
                                        class="h-4 w-4 flex-shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m-8-4l8 4m0 0v10"
                                        />
                                    </svg>

                                    View

                                </a>


                                {{-- Add Package --}}

                                <a
                                    href="{{ route('packages.create', $type) }}"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-2.5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                >

                                    <svg
                                        class="h-4 w-4 flex-shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 4v16m8-8H4"
                                        />
                                    </svg>

                                    Add Package

                                </a>

                            </div>

                        </div>

                    </div>


                    {{-- ========================================= --}}
                    {{-- EXISTING SERVICE ACTIONS --}}
                    {{-- ========================================= --}}

                    <div class="mt-auto border-t border-gray-100 bg-gray-50/50 px-4 py-2.5">

                        <div class="flex items-center gap-2">

                            {{-- Customers --}}

                            <a
                                href="{{ route('services.type', $type->name) }}"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                            >

                                <svg
                                    class="h-4 w-4 flex-shrink-0"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>

                                Customers

                            </a>


                            {{-- Add Customer Service --}}

                            <a
                                href="{{ route('services.create', ['service' => $type->name]) }}"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-semibold ring-1 ring-inset transition hover:opacity-80 {{ $meta['badge'] }} {{ $meta['ring'] }}"
                            >

                                <svg
                                    class="h-4 w-4 flex-shrink-0"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 4v16m8-8H4"
                                    />
                                </svg>

                                Customer

                            </a>


                            {{-- Edit --}}

                            <button
                                type="button"
                                @click="openEdit({
                                    id: {{ $type->id }},
                                    name: @js($type->name),
                                    icon: @js($type->icon),
                                    description: @js($type->description),
                                    status: @js($type->status)
                                })"
                                title="Edit service"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-600 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                            >

                                <svg
                                    class="h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    />
                                </svg>

                            </button>


                            {{-- Delete --}}

                            <form
                                method="POST"
                                action="{{ route('service-types.destroy', $type) }}"
                                onsubmit="return confirm('Delete &quot;{{ $type->name }}&quot;? Customer records will NOT be deleted.')"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    title="Delete service"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                                >

                                    <svg
                                        class="h-4 w-4"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        />
                                    </svg>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full py-16 text-center">

                    <span
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 text-3xl"
                    >
                        📋
                    </span>

                    <p class="mt-4 text-sm font-medium text-gray-500">
                        No services found
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Create your first service category to get started.
                    </p>

                    <button
                        type="button"
                        @click="showAddModal = true"
                        class="mt-4 inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700"
                    >

                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"
                            />
                        </svg>

                        Add Service

                    </button>

                </div>

            @endforelse

        </div>


        {{-- ========================================= --}}
        {{-- ADD SERVICE MODAL --}}
        {{-- ========================================= --}}

        <div
            x-show="showAddModal"
            x-cloak
            class="fixed inset-0 z-50 overflow-y-auto"
        >

            <div
                @click="showAddModal = false"
                class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">

                <div
                    class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-xl"
                    @keydown.escape.window="showAddModal = false"
                >

                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">

                        <h3 class="text-lg font-bold text-gray-900">
                            Add New Service
                        </h3>

                        <button
                            type="button"
                            @click="showAddModal = false"
                            class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600"
                        >

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>

                        </button>

                    </div>


                    <form
                        method="POST"
                        action="{{ route('service-types.store') }}"
                        class="px-6 py-5"
                    >

                        @csrf

                        <div>

                            <x-input-label
                                for="name"
                                value="Service Name *"
                            />

                            <x-text-input
                                id="name"
                                class="mt-1.5 block w-full !py-1.5"
                                type="text"
                                name="name"
                                :value="old('name')"
                                placeholder="Enter service name"
                                required
                                autofocus
                            />

                            <x-input-error
                                :messages="$errors->get('name')"
                                class="mt-1"
                            />

                        </div>


                        <div class="mt-5">

                            <x-input-label
                                for="description"
                                value="Short Description *"
                            />

                            <x-text-input
                                id="description"
                                class="mt-1.5 block w-full !py-1.5"
                                type="text"
                                name="description"
                                :value="old('description')"
                                placeholder="Enter a short description about the service"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('description')"
                                class="mt-1"
                            />

                        </div>


                        <div class="mt-5">

                            <x-input-label
                                for="status"
                                value="Status"
                            />

                            <select
                                id="status"
                                name="status"
                                class="mt-1.5 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            >

                                <option
                                    value="active"
                                    {{ old('status', 'active') === 'active' ? 'selected' : '' }}
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    {{ old('status') === 'inactive' ? 'selected' : '' }}
                                >
                                    Inactive
                                </option>

                            </select>

                            <x-input-error
                                :messages="$errors->get('status')"
                                class="mt-1"
                            />

                        </div>


                        <div class="mt-6 flex justify-end gap-2">

                            <button
                                type="button"
                                @click="showAddModal = false"
                                class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
                            >
                                Add Service
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>


        {{-- ========================================= --}}
        {{-- EDIT SERVICE MODAL --}}
        {{-- ========================================= --}}

        <div
            x-show="editForm"
            x-cloak
            class="fixed inset-0 z-50 overflow-y-auto"
        >

            <div
                @click="closeEdit()"
                class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">

                <div
                    class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-xl"
                    @keydown.escape.window="closeEdit()"
                >

                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">

                        <h3 class="text-lg font-bold text-gray-900">
                            Edit Service
                        </h3>

                        <button
                            type="button"
                            @click="closeEdit()"
                            class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600"
                        >

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>

                        </button>

                    </div>


                    <form
                        x-bind:action="editForm ? '/service-types/' + editForm.id : '#'"
                        method="POST"
                        class="px-6 py-5"
                    >

                        @csrf
                        @method('PUT')


                        <div>

                            <x-input-label
                                for="edit_name"
                                value="Service Name *"
                            />

                            <x-text-input
                                id="edit_name"
                                class="mt-1.5 block w-full !py-1.5"
                                type="text"
                                name="name"
                                x-model="editForm.name"
                                required
                            />

                        </div>


                        <div class="mt-5">

                            <x-input-label
                                for="edit_description"
                                value="Short Description *"
                            />

                            <x-text-input
                                id="edit_description"
                                class="mt-1.5 block w-full !py-1.5"
                                type="text"
                                name="description"
                                x-model="editForm.description"
                                required
                            />

                        </div>


                        <div class="mt-5">

                            <x-input-label
                                for="edit_status"
                                value="Status"
                            />

                            <select
                                id="edit_status"
                                name="status"
                                x-model="editForm.status"
                                class="mt-1.5 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            >

                                <option value="active">
                                    Active
                                </option>

                                <option value="inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>


                        <div class="mt-6 flex justify-end gap-2">

                            <button
                                type="button"
                                @click="closeEdit()"
                                class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
                            >
                                Update Service
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-admin-layout>