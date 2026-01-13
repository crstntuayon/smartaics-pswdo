<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">All Applications</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="text-green-600">{{ session('success') }}</div>
        @endif

        <table class="w-full border">
            <thead>
                <tr>
                    <th>Beneficiary</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>{{ $app->beneficiary->user->name }}</td>
                    <td>{{ $app->assistanceType->name }}</td>
                    <td>₱{{ number_format($app->amount_requested, 2) }}</td>
                    <td>{{ ucfirst($app->status) }}</td>
                    <td>
                        <a href="{{ route('staff.application.show', $app->id) }}" class="text-blue-600">Review</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
