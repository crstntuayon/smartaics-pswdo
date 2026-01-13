<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Review Application</h2>
    </x-slot>

    <div class="p-6">
        <h3>Beneficiary: {{ $application->beneficiary->user->name }}</h3>
        <p>Type: {{ $application->assistanceType->name }}</p>
        <p>Amount Requested: ₱{{ number_format($application->amount_requested, 2) }}</p>
        <p>Status: {{ ucfirst($application->status) }}</p>

        <form method="POST" action="{{ route('staff.application.update', $application->id) }}">
            @csrf

            <div class="mt-4">
                <label>Status</label>
                <select name="status" class="w-full">
                    <option value="approved">Approve</option>
                    <option value="denied">Deny</option>
                </select>
            </div>

            <div class="mt-4">
                <label>Remarks</label>
                <textarea name="remarks" class="w-full">{{ $application->remarks }}</textarea>
            </div>

            <button class="mt-4 bg-green-600 text-white px-4 py-2">
                Update Application
            </button>
        </form>
    </div>
</x-app-layout>
