@extends('layouts.app')

@section('title', 'NAS Devices')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <div class="bg-green-100 text-green-600 px-4 py-3 rounded-lg mb-4 border border-green-200">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden mx-auto max-w-full h-[calc(100vh-140px)] flex flex-col">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex justify-between items-center flex-wrap gap-3 flex-shrink-0">
            <h3 class="text-base font-semibold text-gray-700 m-0">NAS Devices</h3>
            
            <div class="flex gap-2 items-center flex-wrap w-full md:w-auto">
                <button type="button" class="bg-cyan-500 text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-cyan-600 transition-colors" onclick="document.getElementById('import-file').click()">
                    <i class="fas fa-file-import text-xs"></i>
                    <span>Import CSV</span>
                </button>
                
                <a href="{{ route('nas.export', request()->query()) }}" class="bg-green-600 text-white px-3 py-2 rounded-lg text-sm font-medium no-underline flex items-center gap-2 hover:bg-green-700 transition-colors">
                    <i class="fas fa-file-csv text-xs"></i>
                    <span>Export CSV</span>
                </a>
                
                <a href="{{ route('nas.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-medium no-underline flex items-center gap-2 hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Add New NAS</span>
                </a>
            </div>
        </div>
        
        <!-- Hidden Import Form -->
        <form id="import-form" action="{{ route('nas.import') }}" method="POST" enctype="multipart/form-data" class="hidden">
            @csrf
            <input type="file" name="file" id="import-file" accept=".csv" onchange="document.getElementById('import-form').submit()">
        </form>
        
        <!-- Search Form -->
        <div class="p-4 border-b border-gray-200 flex-shrink-0">
            <form action="{{ route('nas.index') }}" method="GET" class="flex gap-2 flex-wrap">
                <input type="hidden" name="sort_by" value="{{ $sortBy }}">
                <input type="hidden" name="sort_order" value="{{ $sortOrder }}">
                
                <div class="flex gap-2 flex-1 flex-nowrap">
                    <select name="per_page" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white cursor-pointer outline-none min-w-[70px] flex-shrink-0" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 10) == '10' ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                    </select>
                    
                    <input type="text" name="search" class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1 min-w-0" placeholder="Search by IP or Name..." value="{{ request('search') }}">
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
                <table class="w-full border-collapse min-w-[800px]">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="width: 50px;">No</th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'nasname', 'sort_order' => ($sortBy == 'nasname' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'nasname' ? 'text-blue-600' : '' }}">
                                    IP Address
                                    @if($sortBy == 'nasname') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'shortname', 'sort_order' => ($sortBy == 'shortname' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'shortname' ? 'text-blue-600' : '' }}">
                                    Shortname
                                    @if($sortBy == 'shortname') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'type', 'sort_order' => ($sortBy == 'type' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'type' ? 'text-blue-600' : '' }}">
                                    Type
                                    @if($sortBy == 'type') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'secret', 'sort_order' => ($sortBy == 'secret' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'secret' ? 'text-blue-600' : '' }}">
                                    Secret
                                    @if($sortBy == 'secret') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'description', 'sort_order' => ($sortBy == 'description' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'description' ? 'text-blue-600' : '' }}">
                                    Description
                                    @if($sortBy == 'description') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nasList as $nas)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-left border-b border-gray-200">{{ $nasList->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200 font-medium">{{ $nas->nasname }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">{{ $nas->shortname }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">{{ $nas->type }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                <span class="cursor-pointer text-blue-500 hover:text-blue-700" onclick="showSecret('{{ $nas->secret }}')" title="Click to view full secret">
                                    {{ strlen($nas->secret) > 8 ? substr($nas->secret, 0, 8) . '...' : $nas->secret }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-left border-b border-gray-200 text-gray-600">{{ $nas->description }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('nas.edit', $nas->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors border border-blue-200" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form id="delete-form-{{ $nas->id }}" action="{{ route('nas.destroy', $nas->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-red-100 text-red-600 hover:bg-red-200 transition-colors border border-red-200" title="Delete" onclick="confirmDelete({{ $nas->id }})">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($nasList->isEmpty())
                        <tr>
                            <td colspan="7" class="px-4 py-3 text-left border-b border-gray-200">
                                <div class="flex flex-col items-center justify-center h-48 text-gray-400 text-center">
                                    <i class="fas fa-network-wired text-3xl mb-3 opacity-50"></i>
                                    <p>No NAS devices found</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($nasList->hasPages() || $nasList->total() > 0)
            <div class="border-t border-gray-200 p-4 flex-shrink-0 bg-white">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <p class="text-sm text-gray-500 m-0">
                        Showing {{ $nasList->firstItem() ?? 0 }} to {{ $nasList->lastItem() ?? 0 }} of {{ $nasList->total() }} results
                    </p>
                    
                    @if($nasList->hasPages())
                    <div class="flex items-center gap-1 flex-wrap">
                        {{-- Previous Page --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ $nasList->previousPageUrl() ? $nasList->previousPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 {{ $nasList->onFirstPage() ? 'bg-gray-50 text-gray-300 border-gray-200 cursor-not-allowed hover:bg-gray-50 hover:text-gray-300 hover:border-gray-200' : '' }}">
                                <i class="fas fa-chevron-left text-xs"></i>
                                <span class="ml-1 hidden sm:inline">Previous</span>
                            </a>
                        </div>
                        
                        {{-- Page Numbers --}}
                        @php
                            $currentPage = $nasList->currentPage();
                            $lastPage = $nasList->lastPage();
                            $startPage = max(1, $currentPage - 1);
                            $endPage = min($lastPage, $startPage + 2);
                            
                            if ($endPage - $startPage < 2) {
                                $startPage = max(1, $endPage - 2);
                            }
                        @endphp
                        
                        {{-- First Page if not in range --}}
                        @if($startPage > 1)
                            <a href="{{ $nasList->url(1) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50">
                                1
                            </a>
                            @if($startPage > 2)
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 text-sm text-gray-500">...</span>
                            @endif
                        @endif
                        
                        {{-- Page Numbers --}}
                        @for($page = $startPage; $page <= $endPage; $page++)
                            <a href="{{ $nasList->url($page) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline {{ $page == $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border border-gray-300 bg-white text-gray-700 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50' }}">
                                {{ $page }}
                            </a>
                        @endfor
                        
                        {{-- Last Page if not in range --}}
                        @if($endPage < $lastPage)
                            @if($endPage < $lastPage - 1)
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 text-sm text-gray-500">...</span>
                            @endif
                            <a href="{{ $nasList->url($lastPage) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline {{ $lastPage == $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border border-gray-300 bg-white text-gray-700 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50' }}">
                                {{ $lastPage }}
                            </a>
                        @endif
                        
                        {{-- Next Page --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ $nasList->nextPageUrl() ? $nasList->nextPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 {{ !$nasList->hasMorePages() ? 'bg-gray-50 text-gray-300 border-gray-200 cursor-not-allowed hover:bg-gray-50 hover:text-gray-300 hover:border-gray-200' : '' }}">
                                <span class="mr-1 hidden sm:inline">Next</span>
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

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
        
        function showSecret(secret) {
            Swal.fire({
                title: 'Full Secret',
                text: secret,
                icon: 'info',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        }
        
        // Menambahkan indikator scroll horizontal untuk tabel di mobile
        document.addEventListener('DOMContentLoaded', function() {
            const tableWrapper = document.querySelector('.flex-1.overflow-auto');
            if (tableWrapper) {
                const table = tableWrapper.querySelector('table');
                if (table && table.offsetWidth > tableWrapper.offsetWidth && window.innerWidth <= 768) {
                    const scrollHint = document.createElement('div');
                    scrollHint.className = 'bg-blue-50 text-blue-600 text-center p-2 text-sm border-t border-blue-100';
                    scrollHint.innerHTML = '<i class="fas fa-arrows-alt-h mr-1"></i> Scroll horizontally to view all columns';
                    tableWrapper.parentNode.insertBefore(scrollHint, tableWrapper.nextSibling);
                }
            }
        });
    </script>
@endsection