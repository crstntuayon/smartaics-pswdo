<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">My Applications</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="text-green-600">{{ session('success') }}</div>
        @endif

        <table class="w-full border">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>{{ $app->assistanceType->name }}</td>
                    <td>₱{{ number_format($app->amount_requested, 2) }}</td>
                    <td>{{ ucfirst($app->status) }}</td>
                    <td>{{ $app->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
