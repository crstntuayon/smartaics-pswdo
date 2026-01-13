<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Beneficiary Profile</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="text-green-600">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('beneficiary.profile.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="mt-4">
                <label>Address</label>
                <input type="text" name="address" value="{{ $beneficiary->address }}" class="w-full">
            </div>

            <div class="mt-4">
                <label>Birthdate</label>
                <input type="date" name="birthdate" value="{{ $beneficiary->birthdate }}" class="w-full">
            </div>

            <div class="mt-4">
                <label>Valid ID</label>
                <input type="file" name="valid_id" class="w-full">
            </div>

            <button class="mt-4 bg-blue-600 text-white px-4 py-2">
                Update Profile
            </button>
        </form>
    </div>
</x-app-layout>
