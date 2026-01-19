@extends('layouts.app')

@section('title', 'Edit Radius User')

@section('content')
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Radius User</h2>
        
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Username -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="username" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           value="{{ $user->username }}"
                           required>
                </div>
                
                <!-- Department -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Department
                    </label>
                    <input type="text" name="department" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           value="{{ $userInfo->department ?? '' }}">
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
                           value="{{ $userInfo->firstname ?? '' }}">
                </div>
                
                <!-- Last Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Last Name
                    </label>
                    <input type="text" name="lastname" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           value="{{ $userInfo->lastname ?? '' }}">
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
                            <option value="{{ $profile->groupname }}" {{ (isset($currentProfile) && $currentProfile == $profile->groupname) ? 'selected' : '' }}>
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
                           value="{{ $user->value }}"
                           required>
                </div>
            </div>
            
            <!-- Notes -->
            <div class="space-y-2 mb-8">
                <label class="block text-sm font-medium text-gray-700">
                    Notes
                </label>
                <textarea name="notes" rows="3"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none">{{ $userInfo->notes ?? '' }}</textarea>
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
                    <i class="fas fa-save mr-2 text-sm"></i>
                    Update User
                </button>
            </div>
        </form>
    </div>
@endsection