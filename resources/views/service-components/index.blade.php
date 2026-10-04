<x-admin-layout title="Service Components">

    <div class="mx-auto max-w-7xl">

        {{-- PAGE HEADER --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('services.index') }}"
                        class="text-sm font-medium text-gray-500 hover:text-sky-600"
                    >
                        Services
                    </a>

                    <span class="text-gray-300">/</span>

                    <span class="text-sm font-medium text-gray-700">
                        Components
                    </span>
                </div>

                <h1 class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $serviceType->name }} Components
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage individual services for {{ $serviceType->name }}.
                </p>
            </div>

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                <div class="flex items-center gap-2 text-sm font-medium text-emerald-700">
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
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                    {{ session('success') }}
                </div>
            </div>
        @endif


        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                <p class="text-sm font-semibold text-rose-700">
                    Please correct the following:
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5 text-xs text-rose-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- ADD COMPONENT --}}
        <div class="mb-6 rounded-2xl border border-sky-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 bg-sky-50/60 px-6 py-5">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-sky-600">

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"
                            />
                        </svg>

                    </div>

                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Add Service
                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">
                            Add an individual service/component under
                            {{ $serviceType->name }}.
                        </p>
                    </div>

                </div>

            </div>


            <form
                method="POST"
                action="{{ route('service-components.store', $serviceType) }}"
                class="p-6"
            >

                @csrf


                {{-- ROW 1 --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- CATEGORY --}}
                    <div>
                        <label
                            for="category"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Category <span class="text-rose-500">*</span>
                        </label>

                        <select
                            id="category"
                            name="category"
                            required
                            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                            <option value="">Select category</option>

                            <option value="Visa" {{ old('category') === 'Visa' ? 'selected' : '' }}>
                                Visa
                            </option>

                            <option value="Air Ticket" {{ old('category') === 'Air Ticket' ? 'selected' : '' }}>
                                Air Ticket
                            </option>

                            <option value="Makkah Hotel" {{ old('category') === 'Makkah Hotel' ? 'selected' : '' }}>
                                Makkah Hotel
                            </option>

                            <option value="Madinah Hotel" {{ old('category') === 'Madinah Hotel' ? 'selected' : '' }}>
                                Madinah Hotel
                            </option>

                            <option value="Meals" {{ old('category') === 'Meals' ? 'selected' : '' }}>
                                Meals
                            </option>

                            <option value="Transport" {{ old('category') === 'Transport' ? 'selected' : '' }}>
                                Transport
                            </option>

                            <option value="Airport Transfer" {{ old('category') === 'Airport Transfer' ? 'selected' : '' }}>
                                Airport Transfer
                            </option>

                            <option value="Ziyarat" {{ old('category') === 'Ziyarat' ? 'selected' : '' }}>
                                Ziyarat
                            </option>

                            <option value="Other" {{ old('category') === 'Other' ? 'selected' : '' }}>
                                Other
                            </option>
                        </select>
                    </div>


                    {{-- NAME --}}
                    <div>
                        <label
                            for="name"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Service Name <span class="text-rose-500">*</span>
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="e.g. Makkah Hotel - 500m from Haram"
                            required
                            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                </div>


                {{-- ROW 2 --}}
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">

                    {{-- PRICE --}}
                    <div>
                        <label
                            for="price"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Price <span class="text-rose-500">*</span>
                        </label>

                        <input
                            id="price"
                            type="number"
                            name="price"
                            value="{{ old('price', 0) }}"
                            min="0"
                            step="0.01"
                            placeholder="0"
                            required
                            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>


                    {{-- PRICE TYPE --}}
                    <div>
                        <label
                            for="price_type"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Price Type <span class="text-rose-500">*</span>
                        </label>

                        <select
                            id="price_type"
                            name="price_type"
                            required
                            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                            <option value="fixed" {{ old('price_type', 'fixed') === 'fixed' ? 'selected' : '' }}>
                                Fixed
                            </option>

                            <option value="per_person" {{ old('price_type') === 'per_person' ? 'selected' : '' }}>
                                Per Person
                            </option>

                            <option value="per_day" {{ old('price_type') === 'per_day' ? 'selected' : '' }}>
                                Per Day
                            </option>

                            <option value="per_person_per_day" {{ old('price_type') === 'per_person_per_day' ? 'selected' : '' }}>
                                Per Person / Per Day
                            </option>

                            <option value="per_trip" {{ old('price_type') === 'per_trip' ? 'selected' : '' }}>
                                Per Trip
                            </option>
                        </select>
                    </div>


                    {{-- DURATION --}}
                    <div>
                        <label
                            for="duration"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Duration
                        </label>

                        <div class="mt-1.5 flex">

                            <input
                                id="duration"
                                type="number"
                                name="duration"
                                value="{{ old('duration') }}"
                                min="1"
                                placeholder="e.g. 4"
                                class="block w-full rounded-l-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            >

                            <span class="inline-flex items-center rounded-r-lg border border-l-0 border-gray-300 bg-gray-50 px-3 text-xs text-gray-500">
                                Days
                            </span>

                        </div>
                    </div>

                </div>


                {{-- DESCRIPTION --}}
                <div class="mt-5">

                    <label
                        for="description"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Enter details about this service..."
                        class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                    >{{ old('description') }}</textarea>

                    <p class="mt-1 text-[11px] text-gray-400">
                        Example: Hotel located approximately 500 meters from Masjid al-Haram.
                    </p>

                </div>


                {{-- TERMS --}}
                <div class="mt-5">

                    <label
                        for="terms_conditions"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Terms & Conditions
                    </label>

                    <textarea
                        id="terms_conditions"
                        name="terms_conditions"
                        rows="3"
                        placeholder="Enter terms and conditions for this service..."
                        class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                    >{{ old('terms_conditions') }}</textarea>

                </div>


                {{-- STATUS --}}
                <div class="mt-5">

                    <label
                        for="status"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 md:w-1/3"
                    >
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                </div>


                {{-- BUTTON --}}
                <div class="mt-6 flex justify-end">

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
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

            </form>

        </div>


        {{-- EXISTING COMPONENTS --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">

                <div class="flex items-center justify-between">

                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Existing Components
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            All individual services currently available under
                            {{ $serviceType->name }}.
                        </p>
                    </div>

                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                        {{ $components->count() }}
                        {{ Str::plural('Service', $components->count()) }}
                    </span>

                </div>

            </div>


            @if($components->count())

                <div class="divide-y divide-gray-100">

                    @foreach($components as $component)

                        <div class="p-5">

                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                                {{-- COMPONENT INFO --}}
                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <span class="rounded-md bg-sky-50 px-2 py-1 text-[10px] font-bold uppercase text-sky-700 ring-1 ring-inset ring-sky-200">
                                            {{ $component->category }}
                                        </span>

                                        @if($component->status === 'active')

                                            <span class="rounded-md bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                                Active
                                            </span>

                                        @else

                                            <span class="rounded-md bg-gray-100 px-2 py-1 text-[10px] font-semibold text-gray-600 ring-1 ring-inset ring-gray-200">
                                                Inactive
                                            </span>

                                        @endif

                                    </div>


                                    <h3 class="mt-2 text-base font-bold text-gray-900">
                                        {{ $component->name }}
                                    </h3>


                                    @if($component->description)

                                        <p class="mt-1 max-w-3xl text-sm leading-5 text-gray-500">
                                            {{ $component->description }}
                                        </p>

                                    @endif


                                    <div class="mt-3 flex flex-wrap gap-2">

                                        <span class="rounded-lg bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 ring-1 ring-inset ring-gray-200">
                                            Rs. {{ number_format($component->price, 2) }}
                                        </span>

                                        <span class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200">
                                            {{ ucwords(str_replace('_', ' ', $component->price_type)) }}
                                        </span>

                                        @if($component->duration)

                                            <span class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                                {{ $component->duration }} Days
                                            </span>

                                        @endif

                                    </div>

                                </div>


                                {{-- ACTIONS --}}
                                <div class="flex flex-shrink-0 items-center gap-2">

                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        onclick="editComponent({{ $component->id }})"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-600 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                                    >
                                        <svg
                                            class="h-3.5 w-3.5"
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

                                        Edit
                                    </button>


                                    {{-- DELETE --}}
                                    <form
                                        method="POST"
                                        action="{{ route('service-components.destroy', [$serviceType, $component->id]) }}"
                                        onsubmit="return confirm('Delete this service?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                                        >
                                            <svg
                                                class="h-3.5 w-3.5"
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

                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>


                            @if($component->terms_conditions)

                                <div class="mt-4 rounded-lg border border-gray-100 bg-gray-50 px-4 py-3">

                                    <p class="text-[10px] font-bold uppercase tracking-wide text-gray-400">
                                        Terms & Conditions
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-gray-600">
                                        {{ $component->terms_conditions }}
                                    </p>

                                </div>

                            @endif

                        </div>

                    @endforeach

                </div>

            @else

                <div class="px-6 py-12 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sky-50 text-sky-500">

                        <svg
                            class="h-7 w-7"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 text-sm font-bold text-gray-900">
                        No components yet
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Add your first individual service using the form above.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- EDIT COMPONENT MODAL --}}
    @foreach($components as $component)

        <div
            id="edit-modal-{{ $component->id }}"
            class="fixed inset-0 z-50 hidden overflow-y-auto"
        >

            <div
                class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"
                onclick="closeComponent({{ $component->id }})"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">

                <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-xl">

                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">

                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Edit Service
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                Update component details.
                            </p>
                        </div>

                        <button
                            type="button"
                            onclick="closeComponent({{ $component->id }})"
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
                        method="POST"
                        action="{{ route('service-components.update', [$serviceType, $component->id]) }}"
                        class="p-6"
                    >

                        @csrf
                        @method('PUT')


                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Category
                                </label>

                                <select
                                    name="category"
                                    required
                                    class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >

                                    @foreach([
                                        'Visa',
                                        'Air Ticket',
                                        'Makkah Hotel',
                                        'Madinah Hotel',
                                        'Meals',
                                        'Transport',
                                        'Airport Transfer',
                                        'Ziyarat',
                                        'Other'
                                    ] as $category)

                                        <option
                                            value="{{ $category }}"
                                            {{ $component->category === $category ? 'selected' : '' }}
                                        >
                                            {{ $category }}
                                        </option>

                                    @endforeach

                                </select>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Service Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ $component->name }}"
                                    required
                                    class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Price
                                </label>

                                <input
                                    type="number"
                                    name="price"
                                    value="{{ $component->price }}"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Price Type
                                </label>

                                <select
                                    name="price_type"
                                    required
                                    class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >

                                    @foreach([
                                        'fixed' => 'Fixed',
                                        'per_person' => 'Per Person',
                                        'per_day' => 'Per Day',
                                        'per_person_per_day' => 'Per Person / Per Day',
                                        'per_trip' => 'Per Trip'
                                    ] as $value => $label)

                                        <option
                                            value="{{ $value }}"
                                            {{ $component->price_type === $value ? 'selected' : '' }}
                                        >
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Duration (Days)
                                </label>

                                <input
                                    type="number"
                                    name="duration"
                                    value="{{ $component->duration }}"
                                    min="1"
                                    class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    required
                                    class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                >
                                    <option
                                        value="active"
                                        {{ $component->status === 'active' ? 'selected' : '' }}
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="inactive"
                                        {{ $component->status === 'inactive' ? 'selected' : '' }}
                                    >
                                        Inactive
                                    </option>
                                </select>
                            </div>

                        </div>


                        <div class="mt-5">

                            <label class="block text-sm font-medium text-gray-700">
                                Description
                            </label>

                            <textarea
                                name="description"
                                rows="3"
                                class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            >{{ $component->description }}</textarea>

                        </div>


                        <div class="mt-5">

                            <label class="block text-sm font-medium text-gray-700">
                                Terms & Conditions
                            </label>

                            <textarea
                                name="terms_conditions"
                                rows="3"
                                class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            >{{ $component->terms_conditions }}</textarea>

                        </div>


                        <div class="mt-6 flex justify-end gap-2">

                            <button
                                type="button"
                                onclick="closeComponent({{ $component->id }})"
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

    @endforeach


    <script>

        function editComponent(id) {
            const modal = document.getElementById('edit-modal-' + id);

            if (modal) {
                modal.classList.remove('hidden');
            }
        }


        function closeComponent(id) {
            const modal = document.getElementById('edit-modal-' + id);

            if (modal) {
                modal.classList.add('hidden');
            }
        }


        document.addEventListener('keydown', function(event) {

            if (event.key !== 'Escape') {
                return;
            }

            document
                .querySelectorAll('[id^="edit-modal-"]')
                .forEach(function(modal) {
                    modal.classList.add('hidden');
                });

        });

    </script>

</x-admin-layout>