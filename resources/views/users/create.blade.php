@extends('layouts.app')

@section('title', 'New Radius User')

@section('content')
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Create New Radius User</h2>
        
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Username -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="username" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors pr-10"
                               placeholder="Enter username"
                               value="{{ old('username') }}"
                               required>
                        <div id="username-loading" class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none hidden">
                            <i class="fas fa-spinner fa-spin text-blue-500"></i>
                        </div>
                    </div>
                    <p id="username-error" class="text-red-500 text-xs mt-1 hidden">Username sudah digunakan!</p>
                </div>
                
                <!-- Department -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Department
                    </label>
                    <input type="text" name="department" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Enter department"
                           value="{{ old('department') }}">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- First Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        First Name
                    </label>
                    <input type="text" name="firstname" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Enter first name"
                           value="{{ old('firstname') }}">
                </div>
                
                <!-- Last Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Last Name
                    </label>
                    <input type="text" name="lastname" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Enter last name"
                           value="{{ old('lastname') }}">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Profile (Group) -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Profile (Group) <span class="text-red-500">*</span>
                    </label>
                    <select name="groupname" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white"
                            required>
                        <option value="">-- Select Profile --</option>
                        @foreach($profiles as $profile)
                            <option value="{{ $profile->groupname }}" {{ old('groupname') == $profile->groupname ? 'selected' : '' }}>
                                {{ $profile->groupname }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Password -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="value" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Enter password"
                           value="{{ old('value') }}"
                           required>
                </div>
            </div>
            
            <!-- Notes -->
            <div class="space-y-2 mb-8">
                <label class="block text-sm font-medium text-gray-700">
                    Notes
                </label>
                <textarea name="notes" rows="3"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                          placeholder="Enter notes">{{ old('notes') }}</textarea>
            </div>
            
            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('users.index') }}" 
                   class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors font-medium text-sm">
                    <i class="fas fa-times mr-2 text-sm"></i>
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    <i class="fas fa-plus mr-2 text-sm"></i>
                    Create User
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const usernameInput = document.querySelector('input[name="username"]');
            const usernameError = document.getElementById('username-error');
            const usernameLoading = document.getElementById('username-loading');
            let timeout = null;

            const checkUsername = async (username) => {
                if (!username) {
                    usernameInput.classList.remove('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
                    usernameInput.classList.add('border-gray-300', 'focus:ring-blue-500', 'focus:border-blue-500');
                    usernameError.classList.add('hidden');
                    return;
                }
                
                // Show loading
                usernameLoading.classList.remove('hidden');
                
                try {
                    const response = await fetch(`{{ url('/users/check-username') }}?username=${encodeURIComponent(username)}`);
                    const data = await response.json();
                    
                    if (data.exists) {
                        usernameInput.classList.remove('border-gray-300', 'focus:ring-blue-500', 'focus:border-blue-500');
                        usernameInput.classList.add('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
                        usernameError.classList.remove('hidden');
                    } else {
                        usernameInput.classList.add('border-gray-300', 'focus:ring-blue-500', 'focus:border-blue-500');
                        usernameInput.classList.remove('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
                        usernameError.classList.add('hidden');
                    }
                } catch (error) {
                    console.error('Error checking username:', error);
                } finally {
                    // Hide loading
                    usernameLoading.classList.add('hidden');
                }
            };

            usernameInput.addEventListener('input', function() {
                clearTimeout(timeout);
                // Reset style saat mengetik
                usernameInput.classList.add('border-gray-300', 'focus:ring-blue-500', 'focus:border-blue-500');
                usernameInput.classList.remove('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
                usernameError.classList.add('hidden');
                
                timeout = setTimeout(() => checkUsername(this.value), 500);
            });

            usernameInput.addEventListener('blur', function() {
                checkUsername(this.value);
            });
        });
    </script>
@endsection