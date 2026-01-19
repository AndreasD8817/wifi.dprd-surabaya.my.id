@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Card NAS -->
        <div class="bg-white p-6 rounded-xl shadow flex items-center">
            <div class="w-[50px] h-[50px] rounded-[10px] flex items-center justify-center text-2xl mr-4 bg-sky-100 text-sky-600">
                <i class="fas fa-server"></i>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $nasCount ?? 0 }}</h3>
                <p class="text-gray-500 text-sm">NAS Devices</p>
            </div>
        </div>

        <!-- Card Users -->
        <div class="bg-white p-6 rounded-xl shadow flex items-center">
            <div class="w-[50px] h-[50px] rounded-[10px] flex items-center justify-center text-2xl mr-4 bg-green-100 text-green-600">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $userCount ?? 0 }}</h3>
                <p class="text-gray-500 text-sm">Users</p>
            </div>
        </div>

        <!-- Card Profiles -->
        <div class="bg-white p-6 rounded-xl shadow flex items-center">
            <div class="w-[50px] h-[50px] rounded-[10px] flex items-center justify-center text-2xl mr-4 bg-purple-100 text-purple-600">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $profileCount ?? 0 }}</h3>
                <p class="text-gray-500 text-sm">Profiles</p>
            </div>
        </div>
    </div>

    <!-- Top Users by Usage Box -->
    <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
        <div class="p-5 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 m-0">Top Users by Usage</h3>
            <a href="{{ route('users.index') }}" class="text-blue-600 no-underline text-sm font-medium hover:text-blue-800">View All Users <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm w-[30px]">No</th>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">Username</th>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">IP Address</th>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">Profile</th>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">Total Usage</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Define formatBytesAuto function
                        if (!function_exists('formatBytesAuto')) {
                            function formatBytesAuto($bytes) {
                                if ($bytes == 0) return '0 MB';
                                
                                $k = 1024;
                                $sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
                                $i = (int)floor(log($bytes) / log($k));
                                
                                if ($i < 2) {
                                    $value = round($bytes / pow($k, 2), 2);
                                    return number_format($value, 2) . ' MB';
                                } else {
                                    $value = round($bytes / pow($k, $i), 2);
                                    return number_format($value, 2) . ' ' . $sizes[$i];
                                }
                            }
                        }
                    @endphp
                    @forelse($topUsers as $user)
                    @php
                        $framedipaddress = $user->latestUsage?->framedipaddress ?? '-';
                        $acctinputoctets = $user->latestUsage?->acctinputoctets ?? 0;
                        $acctoutputoctets = $user->latestUsage?->acctoutputoctets ?? 0;
                        $totalBytes = $acctinputoctets + $acctoutputoctets;
                        $totalUsage = formatBytesAuto($totalBytes);
                    @endphp
                    <tr>
                        <td class="p-4 text-left border-b border-gray-200"><strong>{{ $loop->iteration }}</strong></td>
                        <td class="p-4 text-left border-b border-gray-200"><strong>{{ $user->username }}</strong></td>
                        <td class="p-4 text-left border-b border-gray-200"><span class="font-mono">{{ $framedipaddress }}</span></td>
                        <td class="p-4 text-left border-b border-gray-200">
                            @if($user->groupname)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-md text-xs font-medium">
                                {{ $user->groupname }}
                            </span>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="p-4 text-left border-b border-gray-200"><strong class="text-violet-600">{{ $totalUsage }}</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-5 text-center text-slate-500">No user data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Last Connection Attempts Box -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-5 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 m-0">Last Connection Attempts</h3>
            <a href="{{ route('radpostauth.index') }}" class="text-blue-600 no-underline text-sm font-medium hover:text-blue-800">View All Logs <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">Username</th>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">Reply</th>
                        <th class="p-4 text-left border-b border-gray-200 bg-slate-50 font-semibold text-gray-500 text-sm">Auth Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                    <tr>
                        <td class="p-4 text-left border-b border-gray-200"><strong>{{ $log->username }}</strong></td>
                        <td class="p-4 text-left border-b border-gray-200">
                            <span class="{{ $log->reply == 'Access-Accept' ? 'text-green-600' : 'text-red-500' }} font-medium">
                                {{ $log->reply }}
                            </span>
                        </td>
                        <td class="p-4 text-left border-b border-gray-200">{{ $log->authdate->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    @endforeach
                    @if($recentLogs->isEmpty())
                    <tr><td colspan="3" class="p-5 text-center text-slate-500">No recent logs found.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection