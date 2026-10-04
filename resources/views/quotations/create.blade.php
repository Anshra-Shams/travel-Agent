<x-admin-layout>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <div
        x-data="{
            activeType: @js($type ?? 'booking'),

            customers: @js($customers ?? []),
            serviceTypes: @js($serviceTypes ?? []),
            packages: @js($packages ?? []),
            accounts: @js($accounts ?? []),
            destinations: @js($destinations ?? []),

            customerId: @js(old('customer_id', $quotation->customer_id ?? '')),
            service: @js(old('service', $quotation->service_type ?? '')),
            packageId: @js(old('package_id', $quotation->package_id ?? '')),

            members: Number(@js(old('members', 1))),
            travelDate: @js(old('travel_date', $quotation->travel_date ?? '')),
            destination: @js(old('destination', $quotation->destination ?? '')),

            discount: Number(@js(old('discount', $quotation->discount ?? 0))),
            advance: Number(@js(old('advance', $quotation->deposit_required ?? 0))),

            account: @js(old('account_id', $quotation->account_id ?? '')),

            paymentMethod: @js(old('payment_method', '')),

            status: @js(old('status', $quotation->status ?? 'Pending')),

            validUntil: @js(
                old(
                    'valid_until',
                    $quotation->valid_until
                        ?? now()->addDays(14)->format('Y-m-d')
                )
            ),

            selectedRequirement: null,
            loadingRequirement: false,

            paymentAccounts: [
                {
                    id: 'bank',
                    name: 'Bank'
                },
                {
                    id: 'jazzcash',
                    name: 'JazzCash'
                },
                {
                    id: 'easypaisa',
                    name: 'EasyPaisa'
                }
            ],

            defaultDestinations: [
                'Makkah',
                'Madinah',
                'Jeddah',
                'Riyadh',
                'Saudi Arabia',
                'Dubai',
                'UAE',
                'Istanbul',
                'Turkey',
                'Pakistan'
            ],

            defaultServices: [
                'Umrah',
                'Hajj',
                'Visa',
                'Air Ticket',
                'Makkah Hotel',
                'Madinah Hotel',
                'Transport',
                'Airport Transfer',
                'Ziyarat',
                'Tour Package',
                'Hotel Booking'
            ],

            get serviceOptions() {

                let list = [];

                if (this.serviceTypes && this.serviceTypes.length) {

                    list = this.serviceTypes
                        .map(item => item.name)
                        .filter(Boolean);

                }

                this.defaultServices.forEach(item => {

                    if (!list.includes(item)) {
                        list.push(item);
                    }

                });

                return list;
            },

            get destinationOptions() {

                let list = [];

                if (this.destinations && this.destinations.length) {

                    this.destinations.forEach(item => {

                        if (typeof item === 'object') {

                            const value =
                                item.destination ||
                                item.name ||
                                '';

                            if (value) {
                                list.push(value);
                            }

                        } else {

                            if (item) {
                                list.push(item);
                            }

                        }

                    });

                }

                this.defaultDestinations.forEach(item => {

                    if (!list.includes(item)) {
                        list.push(item);
                    }

                });

                return list;
            },

            get accountOptions() {

                let list = [];

                if (this.accounts && this.accounts.length) {

                    this.accounts.forEach(item => {

                        if (
                            item &&
                            item.id !== undefined &&
                            item.name
                        ) {

                            list.push({
                                id: String(item.id),
                                name: item.name
                            });

                        }

                    });

                }

                return list;
            },

            get filteredPackages() {

                const allPackages = this.packages || [];

                if (!this.service) {
                    return allPackages;
                }

                const selectedService = String(this.service)
                    .trim()
                    .toLowerCase();

                const selectedServiceType = (this.serviceTypes || []).find(
                    serviceType =>
                        String(serviceType.name || '')
                            .trim()
                            .toLowerCase() === selectedService
                );

                const filtered = allPackages.filter(packageItem => {

                    if (!packageItem) {
                        return false;
                    }

                    const packageServiceName =
                        packageItem.service_type?.name || '';

                    const sameName =
                        String(packageServiceName)
                            .trim()
                            .toLowerCase() === selectedService;

                    const sameId =
                        selectedServiceType &&
                        String(packageItem.service_type_id) ===
                        String(selectedServiceType.id);

                    return sameName || sameId;
                });

                return filtered;
            },

            get selectedPackage() {

                return (this.packages || []).find(
                    packageItem =>
                        String(packageItem.id) ===
                        String(this.packageId)
                ) || null;
            },

            get unitAmount() {

                if (!this.selectedPackage) {
                    return 0;
                }

                return Number(
                    this.selectedPackage.final_price || 0
                );
            },

            get subtotal() {

                return (
                    this.unitAmount *
                    Number(this.members || 1)
                );
            },

            get grandTotal() {

                return Math.max(
                    0,
                    this.subtotal -
                    Number(this.discount || 0)
                );
            },

            get remaining() {

                return Math.max(
                    0,
                    this.grandTotal -
                    Number(this.advance || 0)
                );
            },

            fmt(value) {

                return Number(value || 0)
                    .toLocaleString('en-PK');
            },

            changeCustomer() {

                this.selectedRequirement = null;
                this.packageId = '';

                const customer = this.customers.find(
                    item =>
                        String(item.id) ===
                        String(this.customerId)
                );

                if (
                    customer &&
                    customer.travelers
                ) {

                    this.members = Number(
                        customer.travelers
                    );

                }

                this.fetchRequirement();
            },

            changeService() {

                this.selectedRequirement = null;
                this.packageId = '';

                this.fetchRequirement();
            },

            selectPackage(id) {

                this.packageId = id;

                const selected = (this.packages || []).find(
                    item =>
                        String(item.id) ===
                        String(id)
                );

                if (
                    selected &&
                    selected.departure_date &&
                    !this.travelDate
                ) {

                    this.travelDate =
                        selected.departure_date;

                }
            },

            setAdvance() {

                if (
                    Number(this.advance) >
                    Number(this.grandTotal)
                ) {

                    this.advance =
                        Number(this.grandTotal);

                }

                if (
                    Number(this.advance) < 0
                ) {

                    this.advance = 0;
                }
            },

            async fetchRequirement() {

                if (
                    !this.customerId ||
                    !this.service
                ) {

                    this.selectedRequirement = null;
                    return;
                }

                this.loadingRequirement = true;

                try {

                    const url =
                        '{{ route('quotations.requirement') }}'
                        + '?customer_id='
                        + encodeURIComponent(this.customerId)
                        + '&service='
                        + encodeURIComponent(this.service);

                    const response =
                        await fetch(url, {
                            headers: {
                                'Accept':
                                    'application/json'
                            }
                        });

                    if (!response.ok) {
                        throw new Error(
                            'Requirement request failed'
                        );
                    }

                    const data =
                        await response.json();

                    this.selectedRequirement =
                        data.requirement || null;

                    if (
                        this.selectedRequirement
                    ) {

                        if (
                            this.selectedRequirement.travelers
                        ) {

                            this.members =
                                Number(
                                    this.selectedRequirement.travelers
                                );

                        }

                        if (
                            this.selectedRequirement.travel_date
                        ) {

                            this.travelDate =
                                this.selectedRequirement.travel_date;

                        }

                        if (
                            this.selectedRequirement.destination
                        ) {

                            this.destination =
                                this.selectedRequirement.destination;

                        }

                    }

                } catch (error) {

                    console.error(error);

                    this.selectedRequirement = null;

                } finally {

                    this.loadingRequirement = false;

                }
            }
        }"
        x-init="
            $nextTick(() => {
                if (customerId && service) {
                    fetchRequirement();
                }
            })
        "
        class="max-w-7xl mx-auto px-4 py-6"
    >

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>

                <h1 class="text-2xl font-bold text-gray-900">
                    Create New Booking
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Create booking or quotation for selected customer.
                </p>

            </div>

            <a
                href="{{ route('quotations.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50"
            >
                ← Back to Quotations
            </a>

        </div>


        {{-- BOOKING / QUOTATION --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-5">

            <div class="flex gap-3">

                <button
                    type="button"
                    @click="activeType = 'booking'"
                    :class="
                        activeType === 'booking'
                            ? 'bg-green-600 text-white'
                            : 'bg-gray-100 text-gray-700'
                    "
                    class="px-5 py-2.5 rounded-lg font-medium"
                >
                    Booking
                </button>

                <button
                    type="button"
                    @click="activeType = 'quotation'"
                    :class="
                        activeType === 'quotation'
                            ? 'bg-green-600 text-white'
                            : 'bg-gray-100 text-gray-700'
                    "
                    class="px-5 py-2.5 rounded-lg font-medium"
                >
                    Quotation
                </button>

            </div>

        </div>


        {{-- FORM --}}
        <form
            method="POST"
            action="{{ $quotation
                ? route('quotations.update', $quotation)
                : route('quotations.store') }}"
            novalidate
        >

            @csrf

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())

                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-5">

                    <div class="flex items-start gap-3">

                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                            !
                        </div>

                        <div class="min-w-0">

                            <p class="font-semibold text-red-700">
                                Please fix the errors below.
                            </p>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-600">

                                @foreach ($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif

            @if($quotation)
                @method('PUT')
            @endif


            <input
                type="hidden"
                name="type"
                :value="activeType"
            >


            {{-- CUSTOMER & SERVICE --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-5">

                <h2 class="text-lg font-semibold text-gray-900 mb-5">
                    Customer & Service
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- CUSTOMER --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Select Customer
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="customer_id"
                            x-model="customerId"
                            @change="changeCustomer()"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                            <option value="">
                                Select Customer
                            </option>

                            @foreach($customers as $customer)

                                <option
                                    value="{{ $customer->id }}"
                                >
                                    {{ $customer->name }}

                                    @if($customer->phone)
                                        — {{ $customer->phone }}
                                    @endif
                                </option>

                            @endforeach

                        </select>

                        @error('customer_id')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- SERVICE --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Select Service
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="service"
                            x-model="service"
                            @change="changeService()"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                            <option value="">
                                Select Service
                            </option>

                            <template
                                x-for="serviceName in serviceOptions"
                                :key="serviceName"
                            >

                                <option
                                    :value="serviceName"
                                    x-text="serviceName"
                                ></option>

                            </template>

                        </select>

                        @error('service')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- SAVED REQUIREMENT --}}
            <template x-if="selectedRequirement">

                <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-5">

                    <div class="flex items-center justify-between mb-4">

                        <div>

                            <h2 class="text-lg font-semibold text-green-900">
                                Saved Requirement
                            </h2>

                            <p class="text-sm text-green-700">
                                Customer ki saved requirement mil gayi hai.
                            </p>

                        </div>

                        <span
                            class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700"
                            x-text="selectedRequirement.status || 'Saved'"
                        ></span>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <div>

                            <div class="text-xs text-gray-500">
                                Service
                            </div>

                            <div
                                class="font-medium text-gray-900"
                                x-text="selectedRequirement.service_type || '—'"
                            ></div>

                        </div>


                        <div>

                            <div class="text-xs text-gray-500">
                                Destination
                            </div>

                            <div
                                class="font-medium text-gray-900"
                                x-text="selectedRequirement.destination || '—'"
                            ></div>

                        </div>


                        <div>

                            <div class="text-xs text-gray-500">
                                Travelers
                            </div>

                            <div
                                class="font-medium text-gray-900"
                                x-text="selectedRequirement.travelers || 1"
                            ></div>

                        </div>


                        <div>

                            <div class="text-xs text-gray-500">
                                Travel Date
                            </div>

                            <div
                                class="font-medium text-gray-900"
                                x-text="selectedRequirement.travel_date || '—'"
                            ></div>

                        </div>

                    </div>


                    <div
                        x-show="selectedRequirement.requirements"
                        class="mt-4 pt-4 border-t border-green-200"
                    >

                        <div class="text-xs text-gray-500 mb-1">
                            Requirements
                        </div>

                        <div
                            class="text-sm text-gray-800 whitespace-pre-line"
                            x-text="selectedRequirement.requirements"
                        ></div>

                    </div>

                </div>

            </template>


            {{-- LOADING --}}
            <div
                x-show="loadingRequirement"
                x-cloak
                class="mb-5 text-sm text-gray-500"
            >
                Loading saved requirement...
            </div>


            {{-- PACKAGE SECTION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-5">

                <div class="mb-6">

                    <h2 class="text-lg font-semibold text-gray-900">
                        Select Package
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Select package according to the selected service.
                    </p>

                </div>


                {{-- PACKAGE DROPDOWN --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Package

                        <span class="text-red-500">*</span>

                    </label>

                    <select
                        name="package_id"
                        x-model="packageId"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                    >

                        <option value="">
                            Select Package
                        </option>

                        <template
                            x-for="packageItem in filteredPackages"
                            :key="'select-package-' + packageItem.id"
                        >

                            <option
                                :value="packageItem.id"
                                x-text="
                                    packageItem.name
                                    + (
                                        packageItem.duration_days
                                            ? ' — ' + packageItem.duration_days + ' Days'
                                            : ''
                                    )
                                    + ' — Rs. '
                                    + Number(
                                        packageItem.final_price || 0
                                    ).toLocaleString('en-PK')
                                    + ' / Person'
                                "
                            ></option>

                        </template>

                    </select>

                    @error('package_id')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- PACKAGE CARDS --}}
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6"
                >

                    <template
                        x-for="packageItem in filteredPackages"
                        :key="'package-card-' + packageItem.id"
                    >

                        <div
                            @click="selectPackage(packageItem.id)"
                            class="cursor-pointer rounded-xl border-2 p-5 transition duration-200"
                            :class="
                                String(packageId) === String(packageItem.id)
                                    ? 'border-green-600 bg-green-50 ring-2 ring-green-100'
                                    : 'border-gray-200 bg-white hover:border-green-500 hover:shadow-md'
                            "
                        >

                            <div class="mb-5">

                                <h3
                                    class="text-lg font-bold text-gray-900"
                                    x-text="packageItem.name || 'Package'"
                                ></h3>

                            </div>


                            <div class="mb-4">

                                <p class="text-xs text-gray-500 mb-1">
                                    Duration
                                </p>

                                <p
                                    class="font-semibold text-gray-800"
                                    x-text="
                                        packageItem.duration_days
                                            ? packageItem.duration_days + ' Days'
                                            : 'Duration not set'
                                    "
                                ></p>

                            </div>


                            <div class="mb-4">

                                <p class="text-xs text-gray-500 mb-1">
                                    Package Details
                                </p>

                                <p
                                    class="font-medium text-gray-800"
                                    x-text="
                                        packageItem.service_type?.name
                                            || packageItem.name
                                            || 'Package'
                                    "
                                ></p>

                            </div>


                            <div class="border-t border-gray-100 pt-4">

                                <p class="text-xs text-gray-500 mb-1">
                                    Price Per Person
                                </p>

                                <p class="text-2xl font-extrabold text-green-700">

                                    <span
                                        x-text="
                                            'Rs. '
                                            + Number(
                                                packageItem.final_price || 0
                                            ).toLocaleString('en-PK')
                                        "
                                    ></span>

                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Per Person
                                </p>

                            </div>


                            <div
                                x-show="packageItem.departure_date"
                                class="mt-4 text-sm text-gray-600"
                            >

                                <span class="font-medium">
                                    Departure:
                                </span>

                                <span
                                    x-text="packageItem.departure_date"
                                ></span>

                            </div>


                            <div
                                x-show="packageItem.return_date"
                                class="mt-1 text-sm text-gray-600"
                            >

                                <span class="font-medium">
                                    Return:
                                </span>

                                <span
                                    x-text="packageItem.return_date"
                                ></span>

                            </div>


                            <div class="mt-5">

                                <div
                                    class="w-full text-center py-2.5 rounded-lg font-semibold text-sm"
                                    :class="
                                        String(packageId) === String(packageItem.id)
                                            ? 'bg-green-600 text-white'
                                            : 'bg-gray-100 text-gray-700'
                                    "
                                >

                                    <span
                                        x-show="
                                            String(packageId) ===
                                            String(packageItem.id)
                                        "
                                    >
                                        ✓ Package Selected
                                    </span>

                                    <span
                                        x-show="
                                            String(packageId) !==
                                            String(packageItem.id)
                                        "
                                    >
                                        Click to Select
                                    </span>

                                </div>

                            </div>

                        </div>

                    </template>

                </div>

            </div>


            {{-- TRAVEL INFORMATION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-5">

                <h2 class="text-lg font-semibold text-gray-900 mb-5">
                    Travel Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">

                            Travelers

                            <span class="text-red-500">*</span>

                        </label>

                        <input
                            type="number"
                            name="members"
                            x-model.number="members"
                            min="1"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                        @error('members')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Travel Date
                        </label>

                        <input
                            type="date"
                            name="travel_date"
                            x-model="travelDate"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                        @error('travel_date')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Select Destination
                        </label>

                        <select
                            name="destination"
                            x-model="destination"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                            <option value="">
                                Select Destination
                            </option>

                            <template
                                x-for="destinationName in destinationOptions"
                                :key="destinationName"
                            >

                                <option
                                    :value="destinationName"
                                    x-text="destinationName"
                                ></option>

                            </template>

                        </select>

                        @error('destination')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- NOTES & TERMS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-5">

                <h2 class="text-lg font-semibold text-gray-900 mb-5">
                    Notes & Terms
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Notes
                        </label>

                        <textarea
                            name="notes"
                            rows="4"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            placeholder="Additional notes..."
                        >{{ old('notes', $quotation->notes ?? '') }}</textarea>

                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Terms & Conditions
                        </label>

                        <textarea
                            name="terms_conditions"
                            rows="4"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            placeholder="Terms and conditions..."
                        >{{ old('terms_conditions', $quotation->terms_conditions ?? '') }}</textarea>

                        @error('terms_conditions')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- PAYMENT SUMMARY --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-5">

                <h2 class="text-lg font-semibold text-gray-900 mb-5">
                    Payment Summary
                </h2>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <div class="space-y-5">

                        <div class="flex justify-between items-center">

                            <span class="text-gray-600">
                                Travelers
                            </span>

                            <strong
                                class="text-gray-900"
                                x-text="members"
                            ></strong>

                        </div>


                        <div class="flex justify-between items-center">

                            <span class="text-gray-600">
                                Price / Person
                            </span>

                            <strong class="text-gray-900">

                                Rs.

                                <span
                                    x-text="fmt(unitAmount)"
                                ></span>

                            </strong>

                        </div>


                        <div class="flex justify-between items-center">

                            <span class="text-gray-600">
                                Subtotal
                            </span>

                            <strong class="text-gray-900">

                                Rs.

                                <span
                                    x-text="fmt(subtotal)"
                                ></span>

                            </strong>

                        </div>

                    </div>


                    <div class="space-y-5">

                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Discount
                            </label>

                            <input
                                type="number"
                                name="discount"
                                x-model.number="discount"
                                min="0"
                                step="0.01"
                                class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            >

                            @error('discount')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <div class="flex justify-between items-center p-4 rounded-lg bg-green-50 border border-green-200">

                            <span class="font-semibold text-gray-800">
                                Grand Total
                            </span>

                            <strong class="text-xl text-green-700">

                                Rs.

                                <span
                                    x-text="fmt(grandTotal)"
                                ></span>

                            </strong>

                        </div>


                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Advance Payment
                            </label>

                            <input
                                type="number"
                                name="advance"
                                x-model.number="advance"
                                @input="setAdvance()"
                                min="0"
                                step="0.01"
                                class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            >

                            @error('advance')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Payment Method
                            </label>

                            <select
                                name="payment_method"
                                x-model="paymentMethod"
                                class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            >

                                <option value="">
                                    Select Payment Method
                                </option>

                                <option value="Bank">
                                    Bank
                                </option>

                                <option value="JazzCash">
                                    JazzCash
                                </option>

                                <option value="EasyPaisa">
                                    EasyPaisa
                                </option>

                            </select>

                            @error('payment_method')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Payment Account
                            </label>

                            <select
                                name="account_id"
                                x-model="account"
                                class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            >

                                <option value="">
                                    Select Account
                                </option>

                                <template
                                    x-for="accountItem in accountOptions"
                                    :key="'account-' + accountItem.id"
                                >

                                    <option
                                        :value="accountItem.id"
                                        x-text="accountItem.name"
                                    ></option>

                                </template>

                            </select>

                            @error('account_id')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <div class="flex justify-between items-center pt-4 border-t">

                            <span class="font-semibold text-gray-800">
                                Remaining
                            </span>

                            <strong class="text-xl text-red-600">

                                Rs.

                                <span
                                    x-text="fmt(remaining)"
                                ></span>

                            </strong>

                        </div>

                    </div>

                </div>


                <input
                    type="hidden"
                    name="subtotal"
                    :value="subtotal"
                >

                <input
                    type="hidden"
                    name="grand_total"
                    :value="grandTotal"
                >

                <input
                    type="hidden"
                    name="payment_amount"
                    :value="advance"
                >

            </div>


            {{-- BOOKING INFORMATION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-5">

                <h2 class="text-lg font-semibold text-gray-900 mb-5">
                    Booking Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Booking Status
                        </label>

                        <select
                            name="status"
                            x-model="status"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                            @foreach([
                                'Pending',
                                'Processing',
                                'Confirmed',
                                'Completed',
                                'Cancelled'
                            ] as $statusOption)

                                <option
                                    value="{{ $statusOption }}"
                                >
                                    {{ $statusOption }}
                                </option>

                            @endforeach

                        </select>

                        @error('status')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Valid Until
                        </label>

                        <input
                            type="date"
                            name="valid_until"
                            x-model="validUntil"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                        @error('valid_until')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>


                <div class="mt-5 p-4 rounded-lg bg-gray-50 border border-gray-200">

                    <div class="flex justify-between items-center">

                        <span class="font-medium text-gray-700">
                            Remaining Amount
                        </span>

                        <strong class="text-lg text-gray-900">

                            Rs.

                            <span
                                x-text="fmt(remaining)"
                            ></span>

                        </strong>

                    </div>

                </div>

            </div>


            {{-- BUTTONS --}}
            <div class="flex items-center justify-end gap-3">

                <a
                    href="{{ route('quotations.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700"
                >

                    <span
                        x-text="
                            activeType === 'booking'
                                ? 'Create Booking'
                                : 'Create Quotation'
                        "
                    ></span>

                </button>

            </div>

        </form>

    </div>

</x-admin-layout>