@extends('layouts.app')

@section('title', 'Add New NAS')

@section('content')
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Add New NAS Device</h2>
        
        <form action="{{ route('nas.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- IP Address -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        IP Address <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nasname" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g. 192.168.1.1"
                           required>
                </div>
                
                <!-- Shortname -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        NAS Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="shortname" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g. Mikrotik-Utama"
                           required>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Type -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Type <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="type" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           value="other"
                           placeholder="e.g. other, cisco, mikrotik"
                           required>
                </div>
                
                <!-- Secret -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Secret <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="secret" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Radius Secret"
                           required>
                </div>
            </div>
            
            <!-- Description -->
            <div class="space-y-2 mb-8">
                <label class="block text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                          placeholder="Optional description of the NAS device"></textarea>
            </div>
            
            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('nas.index') }}" 
                   class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors font-medium text-sm">
                    <i class="fas fa-times mr-2 text-sm"></i>
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    <i class="fas fa-plus mr-2 text-sm"></i>
                    Add NAS Device
                </button>
            </div>
        </form>
    </div>
@endsection