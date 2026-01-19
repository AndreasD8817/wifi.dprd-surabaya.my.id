@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Profile</h2>
        
        <form action="{{ route('profiles.update', $profile->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Group Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Group Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="groupname" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Enter group name"
                           value="{{ old('groupname', $profile->groupname) }}"
                           required>
                </div>
                
                <!-- Value (Mikrotik Group) -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Value (Mikrotik Group) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="value" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Enter Mikrotik group name"
                           value="{{ old('value', $profile->value) }}"
                           required>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('profiles.index') }}" 
                   class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors font-medium text-sm">
                    <i class="fas fa-times mr-2 text-sm"></i>
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    <i class="fas fa-save mr-2 text-sm"></i>
                    Update Profile
                </button>
            </div>
        </form>
    </div>
@endsection
