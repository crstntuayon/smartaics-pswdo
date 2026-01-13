<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Apply for AICS</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('beneficiary.application.store') }}">
            @csrf

            <div class="mt-4">
                <label>Assistance Type</label>
                <select name="assistance_type_id" class="w-full">
                    <option value="">Select Type</option>
                    @foreach($assistanceTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <label>Amount Requested</label>
                <input type="number" name="amount_requested" class="w-full">
            </div>

            <button class="mt-4 bg-green-600 text-white px-4 py-2">
                Submit Application
            </button>
        </form>
    </div>
</x-app-layout>
