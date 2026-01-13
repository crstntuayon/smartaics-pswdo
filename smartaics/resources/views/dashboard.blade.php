<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Staff Dashboard</h2>
    </x-slot>

    <div class="p-6 space-y-6">

        <div class="bg-white shadow rounded p-4">
            <h3 class="font-bold">Pending Applications</h3>
            <p class="text-2xl">{{ $pendingApplications }}</p>
        </div>

        <div class="bg-white shadow rounded p-4">
            <h3 class="font-bold">Applications by Assistance Type</h3>
            <ul>
                @foreach($typeCounts as $type)
                    <li>{{ $type->name }}: {{ $type->applications_count }}</li>
                @endforeach
            </ul>
        </div>

    </div>
</x-app-layout>
