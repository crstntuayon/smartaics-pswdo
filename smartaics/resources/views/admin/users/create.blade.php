<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center text-gray-500 hover:text-gray-700 font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M12.293 16.707a1 1 0 01-1.414 0L5 10.828l5.879-5.879a1 1 0 111.414 1.414L8.414 10l3.879 3.879a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Back
            </a>
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">Create User</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <!-- Card Container -->
            <div class="bg-white shadow-lg rounded-lg p-8 space-y-6">

                <!-- Success Message -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Form Header -->
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Enter User Details</h3>

                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Name</label>
                        <input type="text" name="name" placeholder="Enter full name" 
                               value="{{ old('name') }}"
                               class="w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200 p-3">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" name="email" placeholder="Enter email address" 
                               value="{{ old('email') }}"
                               class="w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200 p-3">
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Phone</label>
                        <input type="text" name="phone" placeholder="Enter phone number" 
                               value="{{ old('phone') }}"
                               class="w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200 p-3">
                        @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Role</label>
                        <select name="role_id" 
                                class="w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200 p-3">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Password</label>
                        <input type="password" name="password" placeholder="Enter password" 
                               class="w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200 p-3">
                        @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm password" 
                               class="w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200 p-3">
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition duration-150">
                            Create User
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
