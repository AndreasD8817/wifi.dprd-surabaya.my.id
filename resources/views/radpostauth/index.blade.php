@extends('layouts.app')

@section('title', 'Connection Logs')

@section('content')
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mx-auto max-w-full h-[calc(100vh-140px)] flex flex-col">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex justify-between items-center flex-wrap gap-3 flex-shrink-0">
            <h3 class="text-base font-semibold text-gray-700 m-0">Connection Logs</h3>
            
            <form action="{{ route('radpostauth.index') }}" method="GET" class="flex gap-2 flex-wrap w-full">
                <input type="hidden" name="sort_by" value="{{ $sortBy }}">
                <input type="hidden" name="sort_order" value="{{ $sortOrder }}">
                
                <div class="flex gap-2 flex-1 flex-nowrap">
                    <select name="per_page" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white cursor-pointer outline-none min-w-[70px] flex-shrink-0" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 10) == '10' ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                    </select>
                    
                    <input type="text" name="search" class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1 min-w-0" placeholder="Search..." value="{{ request('search') }}">
                </div>
                
                <button type="submit" class="bg-blue-600 text-white border-none px-4 py-2 rounded-lg cursor-pointer text-sm flex-shrink-0 flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </button>
            </form>
        </div>
        
        <!-- Content Area -->
        <div class="flex-1 overflow-hidden flex flex-col">
            <!-- Table Wrapper -->
            <div class="flex-1 overflow-auto">
                <table class="w-full border-collapse min-w-[500px]">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="width: 60px;">No</th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'username', 'sort_order' => ($sortBy == 'username' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'username' ? 'text-blue-600' : '' }}">
                                    Username
                                    @if($sortBy == 'username') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'reply', 'sort_order' => ($sortBy == 'reply' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'reply' ? 'text-blue-600' : '' }}">
                                    Reply
                                    @if($sortBy == 'reply') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'authdate', 'sort_order' => ($sortBy == 'authdate' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'authdate' ? 'text-blue-600' : '' }}">
                                    Auth Date
                                    @if($sortBy == 'authdate') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td class="px-4 py-3 text-left border-b border-gray-200">{{ $logs->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200"><strong>{{ $log->username }}</strong></td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                <span class="px-3 py-1 rounded-full text-xs font-medium inline-block min-w-[100px] text-center {{ $log->reply == 'Access-Accept' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                    {{ $log->reply }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">{{ $log->authdate->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        @endforeach
                        
                        @if($logs->isEmpty())
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-left border-b border-gray-200">
                                <div class="flex flex-col items-center justify-center h-48 text-gray-400 text-center">
                                    <i class="fas fa-inbox text-3xl mb-3 opacity-50"></i>
                                    <p>No logs found</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($logs->hasPages() || $logs->total() > 0)
            <div class="border-t border-gray-200 p-4 flex-shrink-0 bg-white">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <p class="text-sm text-gray-500 m-0">
                        Showing {{ $logs->firstItem() ?? 0 }} to {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} results
                    </p>
                    
                    @if($logs->hasPages())
                    <div class="flex items-center gap-1 flex-wrap">
                        {{-- Previous Page --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ $logs->previousPageUrl() ? $logs->previousPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 {{ $logs->onFirstPage() ? 'bg-gray-50 text-gray-300 border-gray-200 cursor-not-allowed hover:bg-gray-50 hover:text-gray-300 hover:border-gray-200' : '' }}">
                                <i class="fas fa-chevron-left text-xs"></i>
                                <span class="ml-1">Previous</span>
                            </a>
                        </div>
                        
                        {{-- Page Numbers --}}
                        @php
                            $currentPage = $logs->currentPage();
                            $lastPage = $logs->lastPage();
                            $startPage = max(1, $currentPage - 1);
                            $endPage = min($lastPage, $startPage + 2);
                            
                            if ($endPage - $startPage < 2) {
                                $startPage = max(1, $endPage - 2);
                            }
                        @endphp
                        
                        {{-- First Page if not in range --}}
                        @if($startPage > 1)
                            <a href="{{ $logs->url(1) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50">
                                1
                            </a>
                            @if($startPage > 2)
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 text-sm text-gray-500">...</span>
                            @endif
                        @endif
                        
                        {{-- Page Numbers --}}
                        @for($page = $startPage; $page <= $endPage; $page++)
                            <a href="{{ $logs->url($page) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline {{ $page == $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border border-gray-300 bg-white text-gray-700 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50' }}">
                                {{ $page }}
                            </a>
                        @endfor
                        
                        {{-- Last Page if not in range --}}
                        @if($endPage < $lastPage)
                            @if($endPage < $lastPage - 1)
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 text-sm text-gray-500">...</span>
                            @endif
                            <a href="{{ $logs->url($lastPage) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline {{ $lastPage == $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border border-gray-300 bg-white text-gray-700 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50' }}">
                                {{ $lastPage }}
                            </a>
                        @endif
                        
                        {{-- Next Page --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ $logs->nextPageUrl() ? $logs->nextPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 {{ !$logs->hasMorePages() ? 'bg-gray-50 text-gray-300 border-gray-200 cursor-not-allowed hover:bg-gray-50 hover:text-gray-300 hover:border-gray-200' : '' }}">
                                <span class="mr-1">Next</span>
                                <i class="fas fa-chevron-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection