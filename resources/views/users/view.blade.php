@extends('layouts.app')

@section('title', 'View Radius User')

@section('content')
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mx-auto max-w-6xl h-[calc(100vh-140px)] flex flex-col">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex justify-between items-center flex-wrap gap-3 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="bg-blue-100 p-2 rounded-full text-blue-600">
                    <i class="fas fa-user text-lg"></i>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-700 m-0">User Details</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $user->username }}</p>
                </div>
            </div>
            
            <div class="flex gap-2 items-center flex-wrap">
                <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class="fas fa-arrow-left mr-2 text-xs"></i>
                    <span>Back</span>
                </a>
                <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                    <i class="fas fa-edit mr-2 text-xs"></i>
                    <span>Edit User</span>
                </a>
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="flex-1 overflow-hidden flex flex-col">
            <div class="flex-1 overflow-auto p-4 md:p-6">
                <!-- User Information Section -->
                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-id-card text-blue-500"></i>
                        Profile Information
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                        <!-- Username -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Username</label>
                            <div class="text-gray-900 font-medium text-sm">{{ $user->username }}</div>
                        </div>
                        
                        <!-- Password -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Password</label>
                            <div class="text-gray-900 font-mono text-sm bg-white inline-block px-2 py-0.5 rounded border border-gray-200">{{ $user->value }}</div>
                        </div>
                        
                        <!-- Profile Group -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Profile (Group)</label>
                            <div class="text-blue-600 font-medium text-sm">
                                <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs font-medium">
                                    {{ $userProfile->groupname ?? 'No Profile' }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Department -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Department</label>
                            <div class="text-gray-900 text-sm">{{ $userInfo->department ?? '-' }}</div>
                        </div>
                        
                        <!-- Full Name -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Full Name</label>
                            <div class="text-gray-900 text-sm">{{ trim(($userInfo->firstname ?? '') . ' ' . ($userInfo->lastname ?? '')) ?: '-' }}</div>
                        </div>
                        
                        <!-- Notes -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Notes</label>
                            <div class="text-gray-600 text-sm italic">{{ $userInfo->notes ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Usage Information Section -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-pie text-blue-500"></i>
                        Latest Usage Session
                    </h4>
                    
                    @if($user->latestUsage)
                        @php
                            // Helper function for formatting data size
                            function formatSize($bytes) {
                                if ($bytes >= 1099511627776) { // 1 TB
                                    return number_format($bytes / 1099511627776, 2) . ' TB';
                                }
                                if ($bytes >= 1073741824) { // 1 GB
                                    return number_format($bytes / 1073741824, 2) . ' GB';
                                }
                                if ($bytes >= 1048576) { // 1 MB
                                    return number_format($bytes / 1048576, 2) . ' MB';
                                }
                                if ($bytes >= 1024) { // 1 KB
                                    return number_format($bytes / 1024, 2) . ' KB';
                                }
                                return $bytes . ' B';
                            }
                            
                            // Helper function for protocol name
                            function getProtocolName($protocol) {
                                $protocols = [
                                    '1' => 'PPP',
                                    '2' => 'SLIP',
                                    '3' => 'ARAP',
                                    '4' => 'Gandalf',
                                    '5' => 'XYLOGICS',
                                    '6' => 'X.75 Synchronous',
                                    '255' => 'None/Unknown'
                                ];
                                return $protocols[$protocol] ?? 'Unknown (' . $protocol . ')';
                            }

                            $usage = $user->latestUsage;
                            $inputBytes = $usage->acctinputoctets ?? 0;
                            $outputBytes = $usage->acctoutputoctets ?? 0;
                            $totalBytes = $inputBytes + $outputBytes;
                        @endphp

                        <!-- Data Stats Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
                                <div class="text-blue-500 text-xs font-medium mb-1">Data Download</div>
                                <div class="text-lg font-bold text-gray-800">{{ formatSize($inputBytes) }}</div>
                                <div class="text-xs text-gray-500 mt-1">Bytes In</div>
                            </div>
                            
                            <div class="bg-green-50 rounded-lg p-4 border border-green-100">
                                <div class="text-green-500 text-xs font-medium mb-1">Data Upload</div>
                                <div class="text-lg font-bold text-gray-800">{{ formatSize($outputBytes) }}</div>
                                <div class="text-xs text-gray-500 mt-1">Bytes Out</div>
                            </div>
                            
                            <div class="bg-purple-50 rounded-lg p-4 border border-purple-100">
                                <div class="text-purple-500 text-xs font-medium mb-1">Total Data</div>
                                <div class="text-lg font-bold text-gray-800">{{ formatSize($totalBytes) }}</div>
                                <div class="text-xs text-gray-500 mt-1">Combined Transfer</div>
                            </div>
                        </div>

                        <!-- Usage Details Table -->
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[600px]">
                                    <tbody class="divide-y divide-gray-200">
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">NAS IP Address</td>
                                            <td class="px-4 py-3 text-sm text-gray-900 font-mono">{{ $usage->nasipaddress ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">Session Start Time</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">
                                                @if($usage->acctstarttime)
                                                    <div class="flex flex-col">
                                                        <span class="font-medium">{{ \Carbon\Carbon::parse($usage->acctstarttime)->format('d M Y') }}</span>
                                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($usage->acctstarttime)->format('H:i:s') }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 text-sm">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">Last Update Time</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">
                                                @if($usage->acctupdatetime)
                                                    <div class="flex flex-col">
                                                        <span class="font-medium">{{ \Carbon\Carbon::parse($usage->acctupdatetime)->format('d M Y') }}</span>
                                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($usage->acctupdatetime)->format('H:i:s') }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 text-sm">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">User IP Address</td>
                                            <td class="px-4 py-3 text-sm text-gray-900 font-mono">{{ $usage->framedipaddress ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">NAS Port (Called Station)</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $usage->calledstationid ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">Client Address</td>
                                            <td class="px-4 py-3 text-sm text-gray-900 font-mono">{{ $usage->callingstationid ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 text-xs font-medium text-gray-500 bg-gray-50 whitespace-nowrap">Connection Protocol</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">
                                                {{ getProtocolName($usage->framedprotocol ?? '') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                            <a href="{{ route('users.index') }}" 
                               class="inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-arrow-left mr-2 text-xs"></i>
                                Back to Users List
                            </a>
                            <a href="{{ route('users.edit', $user->id) }}" 
                               class="inline-flex justify-center items-center px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                <i class="fas fa-edit mr-2 text-xs"></i>
                                Edit User
                            </a>
                        </div>
                        
                    @else
                        <!-- No Data State -->
                        <div class="bg-yellow-50 border border-yellow-100 rounded-lg p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-circle text-yellow-500 mt-0.5"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-yellow-700 mb-2">
                                        No usage data found for this user. The user has not logged in yet or the accounting records are missing.
                                    </p>
                                    <div class="flex gap-3">
                                        <a href="{{ route('users.index') }}" 
                                           class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                                            Back to Users
                                        </a>
                                        <a href="{{ route('users.edit', $user->id) }}" 
                                           class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700">
                                            Edit User
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection