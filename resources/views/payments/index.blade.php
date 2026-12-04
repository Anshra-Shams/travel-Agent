<x-admin-layout title="Payment Methods">

    @php
        $editId = old('edit_id') ? (int) old('edit_id') : null;
        $isEditError = $editId !== null;
        $editMethod = $editId ? $methods->firstWhere('id', $editId) : null;

        $editData = $editMethod ? [
            'id' => $editMethod->id,
            'name' => old('name', $editMethod->name),
            'type' => old('type', $editMethod->type),
            'account_title' => old('account_title', $editMethod->account_title),
            'account_number' => old('account_number', $editMethod->account_number),
            'iban' => old('iban', $editMethod->iban),
            'bank_name' => old('bank_name', $editMethod->bank_name),
            'branch_code' => old('branch_code', $editMethod->branch_code),
            'instructions' => old('instructions', $editMethod->instructions),
            'status' => old('status', $editMethod->status),
        ] : null;
    @endphp

    <div
        x-data="{
            showAddModal: @js($errors->any() && !$isEditError),
            editForm: @js($editData),

            openEdit(method) {
                this.editForm = { ...method };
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
                    Payment Methods
                </h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Manage bank accounts, mobile wallets, cash and other payment methods.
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
                Add Payment Method
            </button>

        </div>

        {{-- Success Alert --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Payment Methods Grid --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

            @forelse($methods as $method)

                @php
                    $typeColors = [
                        'cash' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        'bank_transfer' => 'bg-sky-50 text-sky-700 ring-sky-200',
                        'mobile_wallet' => 'bg-violet-50 text-violet-700 ring-violet-200',
                        'card' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                        'cheque' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        'other' => 'bg-slate-100 text-slate-700 ring-slate-200',
                    ];
                    $badgeClass = $typeColors[$method->type] ?? $typeColors['other'];
                @endphp

                <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">

                    {{-- Card Header --}}
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 p-4">

                        <div class="min-w-0">
                            <h2 class="truncate text-lg font-bold text-slate-900">
                                {{ $method->name }}
                            </h2>
                            <span class="mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $badgeClass }}">
                                {{ $method->typeLabel() }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('payment-methods.toggle', $method) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                title="Click to toggle status"
                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset transition {{ $method->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 ring-slate-200 hover:bg-slate-200' }}"
                            >
                                <span class="h-1.5 w-1.5 rounded-full {{ $method->status === 'active' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ $method->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>

                    </div>

                    {{-- Card Details --}}
                    <div class="flex-1 space-y-2 p-4 text-sm">

                        @if($method->account_title)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Account Title</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $method->account_title }}</span>
                            </div>
                        @endif

                        @if($method->bank_name)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Bank / Provider</span>
                                <span class="font-medium text-slate-800 text-right">{{ $method->bank_name }}</span>
                            </div>
                        @endif

                        @if($method->account_number)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Account No.</span>
                                <span class="font-mono text-sm font-semibold text-slate-800 text-right">{{ $method->account_number }}</span>
                            </div>
                        @endif

                        @if($method->iban)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">IBAN</span>
                                <span class="font-mono text-xs font-semibold text-slate-700 text-right break-all">{{ $method->iban }}</span>
                            </div>
                        @endif

                        @if($method->branch_code)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Branch Code</span>
                                <span class="font-medium text-slate-800 text-right">{{ $method->branch_code }}</span>
                            </div>
                        @endif

                        @if(!$method->account_title && !$method->bank_name && !$method->account_number && !$method->iban)
                            <p class="text-slate-400 italic">No account details added.</p>
                        @endif

                        @if($method->instructions)
                            <div class="mt-2 rounded-lg bg-slate-50 p-2.5 text-xs text-slate-600">
                                {{ $method->instructions }}
                            </div>
                        @endif

                    </div>

                    {{-- Card Actions --}}
                    <div class="flex items-center gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-2.5">

                        <button
                            type="button"
                            @click="openEdit({
                                id: {{ $method->id }},
                                name: @js($method->name),
                                type: @js($method->type),
                                account_title: @js($method->account_title),
                                account_number: @js($method->account_number),
                                iban: @js($method->iban),
                                bank_name: @js($method->bank_name),
                                branch_code: @js($method->branch_code),
                                instructions: @js($method->instructions),
                                status: @js($method->status)
                            })"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                        >
                            Edit
                        </button>

                        <form
                            method="POST"
                            action="{{ route('payment-methods.destroy', $method) }}"
                            onsubmit="return confirm('Delete payment method &quot;{{ $method->name }}&quot;?');"
                            class="flex-1"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-rose-600 transition hover:border-rose-200 hover:bg-rose-50"
                            >
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sky-50 text-2xl">
                        💳
                    </div>
                    <h2 class="mt-3 text-lg font-semibold text-slate-800">
                        No payment methods added yet
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Add your bank accounts, mobile wallets (JazzCash / EasyPaisa), or cash options.
                    </p>
                    <button
                        type="button"
                        @click="showAddModal = true"
                        class="mt-4 inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700"
                    >
                        + Add Payment Method
                    </button>
                </div>

            @endforelse

        </div>


        {{-- ADD PAYMENT METHOD MODAL --}}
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
                    <h2 class="text-lg font-bold text-slate-900">Add Payment Method</h2>
                    <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-slate-600">
                        ✕
                    </button>
                </div>

                <form method="POST" action="{{ route('payment-methods.store') }}" class="space-y-4 p-5">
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

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Method Name *</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="e.g. Meezan Bank, JazzCash, Cash"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Type *</label>
                            <select
                                name="type"
                                required
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                                @foreach($types as $key => $label)
                                    <option value="{{ $key }}" @selected(old('type', 'bank_transfer') === $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Account Title</label>
                            <input
                                type="text"
                                name="account_title"
                                value="{{ old('account_title') }}"
                                placeholder="e.g. Al-Harmain Travels"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Bank / Wallet Provider</label>
                            <input
                                type="text"
                                name="bank_name"
                                value="{{ old('bank_name') }}"
                                placeholder="e.g. Meezan Bank / EasyPaisa"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Account / Wallet Number</label>
                            <input
                                type="text"
                                name="account_number"
                                value="{{ old('account_number') }}"
                                placeholder="e.g. 0123456789"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Branch Code</label>
                            <input
                                type="text"
                                name="branch_code"
                                value="{{ old('branch_code') }}"
                                placeholder="e.g. 0304"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">IBAN</label>
                            <input
                                type="text"
                                name="iban"
                                value="{{ old('iban') }}"
                                placeholder="e.g. PK36MEZN000..."
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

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
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Instructions / Notes</label>
                        <textarea
                            name="instructions"
                            rows="2"
                            placeholder="Optional payment instructions for staff or customers..."
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                        >{{ old('instructions') }}</textarea>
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
                            Save Payment Method
                        </button>
                    </div>
                </form>
            </div>
        </div>


        {{-- EDIT PAYMENT METHOD MODAL --}}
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
                    <h2 class="text-lg font-bold text-slate-900">Edit Payment Method</h2>
                    <button type="button" @click="closeEdit()" class="text-slate-400 hover:text-slate-600">
                        ✕
                    </button>
                </div>

                <form
                    method="POST"
                    :action="'{{ url('/payment-methods') }}/' + (editForm ? editForm.id : '')"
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
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Method Name *</label>
                                    <input
                                        type="text"
                                        name="name"
                                        x-model="editForm.name"
                                        required
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Type *</label>
                                    <select
                                        name="type"
                                        x-model="editForm.type"
                                        required
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                        @foreach($types as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Account Title</label>
                                    <input
                                        type="text"
                                        name="account_title"
                                        x-model="editForm.account_title"
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Bank / Wallet Provider</label>
                                    <input
                                        type="text"
                                        name="bank_name"
                                        x-model="editForm.bank_name"
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Account / Wallet Number</label>
                                    <input
                                        type="text"
                                        name="account_number"
                                        x-model="editForm.account_number"
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Branch Code</label>
                                    <input
                                        type="text"
                                        name="branch_code"
                                        x-model="editForm.branch_code"
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">IBAN</label>
                                    <input
                                        type="text"
                                        name="iban"
                                        x-model="editForm.iban"
                                        class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                    >
                                </div>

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
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700">Instructions / Notes</label>
                                <textarea
                                    name="instructions"
                                    rows="2"
                                    x-model="editForm.instructions"
                                    class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500"
                                ></textarea>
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
                            Update Payment Method
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-admin-layout>
