@extends('layouts.app')

@section('title', 'Radius Users')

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
            <h3 class="text-base font-semibold text-gray-700 m-0">Radius Users</h3>
            
            <div class="flex gap-2 items-center flex-wrap w-full md:w-auto">
                <button type="button" id="togglePasswordBtn" class="bg-yellow-500 text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-yellow-600 transition-colors" onclick="toggleAllPasswords()">
                    <i class="fas fa-eye-slash text-xs"></i>
                    <span>View All Passwords</span>
                </button>
                
                <button type="button" class="bg-cyan-500 text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-cyan-600 transition-colors" onclick="document.getElementById('import-file').click()">
                    <i class="fas fa-file-import text-xs"></i>
                    <span>Import CSV</span>
                </button>
                
                <a href="{{ route('users.export', request()->query()) }}" class="bg-green-600 text-white px-3 py-2 rounded-lg text-sm font-medium no-underline flex items-center gap-2 hover:bg-green-700 transition-colors">
                    <i class="fas fa-file-csv text-xs"></i>
                    <span>Export CSV</span>
                </a>
                
                <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-medium no-underline flex items-center gap-2 hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Add New User</span>
                </a>
            </div>
        </div>
        
        <!-- Hidden Import Form -->
        <form id="import-form" action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data" class="hidden">
            @csrf
            <input type="file" name="file" id="import-file" accept=".csv" onchange="document.getElementById('import-form').submit()">
        </form>
        
        <!-- Search Form -->
        <div class="p-4 border-b border-gray-200 flex-shrink-0">
            <form action="{{ route('users.index') }}" method="GET" class="flex gap-2 flex-wrap">
                <input type="hidden" name="sort_by" value="{{ $sortBy }}">
                <input type="hidden" name="sort_order" value="{{ $sortOrder }}">
                
                <div class="flex gap-2 flex-1 flex-nowrap">
                    <select name="per_page" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white cursor-pointer outline-none min-w-[70px] flex-shrink-0" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 10) == '10' ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                    </select>
                    
                    <input type="text" name="search" class="px-3 py-2 border border-gray-300 rounded-lg text-sm flex-1 min-w-0" placeholder="Search Username or Full Name..." value="{{ request('search') }}">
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
                @php
                    // Define formatBytesAuto function once outside the loop
                    function formatBytesAuto($bytes) {
                        if ($bytes == 0) return ['value' => '0', 'unit' => 'MB', 'formatted' => '0 MB'];
                        
                        $k = 1024;
                        $sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
                        $i = (int)floor(log($bytes) / log($k));
                        
                        if ($i < 2) {
                            // Jika kurang dari 1 MB, tetap tampilkan dalam MB dengan 2 desimal
                            $value = round($bytes / pow($k, 2), 2);
                            return [
                                'value' => number_format($value, 2),
                                'unit' => 'MB',
                                'formatted' => number_format($value, 2) . ' MB',
                                'raw' => $value
                            ];
                        } else {
                            // Untuk GB, TB, dll
                            $value = round($bytes / pow($k, $i), 2);
                            return [
                                'value' => number_format($value, 2),
                                'unit' => $sizes[$i],
                                'formatted' => number_format($value, 2) . ' ' . $sizes[$i],
                                'raw' => $value
                            ];
                        }
                    }
                @endphp
                <table class="w-full border-collapse">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="width: 60px;">No</th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="min-width: 120px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'firstname', 'sort_order' => ($sortBy == 'firstname' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'firstname' ? 'text-blue-600' : '' }}">
                                    Full Name
                                    @if($sortBy == 'firstname') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="min-width: 120px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'username', 'sort_order' => ($sortBy == 'username' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'username' ? 'text-blue-600' : '' }}">
                                    Username
                                    @if($sortBy == 'username') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="min-width: 100px;">Password</th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="min-width: 100px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'groupname', 'sort_order' => ($sortBy == 'groupname' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'groupname' ? 'text-blue-600' : '' }}">
                                    Profile
                                    @if($sortBy == 'groupname') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="min-width: 120px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'framedipaddress', 'sort_order' => ($sortBy == 'framedipaddress' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'framedipaddress' ? 'text-blue-600' : '' }}">
                                    IP Address
                                    @if($sortBy == 'framedipaddress') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="min-width: 140px;">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'total_usage', 'sort_order' => ($sortBy == 'total_usage' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-gray-500 no-underline flex items-center gap-1.5 cursor-pointer transition-colors hover:text-blue-600 {{ $sortBy == 'total_usage' ? 'text-blue-600' : '' }}">
                                    Total Usage
                                    @if($sortBy == 'total_usage') 
                                        <i class="fas fa-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }} text-xs"></i> 
                                    @else 
                                        <i class="fas fa-sort text-xs opacity-30"></i> 
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-left border-b border-gray-200 bg-gray-50 font-semibold text-gray-500 text-sm whitespace-nowrap sticky top-0 z-10" style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        @php
                            // Mengambil IP address dari data usage terbaru
                            $framedipaddress = $user->latestUsage?->framedipaddress ?? '-';
                            
                            // Mengambil data usage
                            $acctinputoctets = $user->latestUsage?->acctinputoctets ?? 0;
                            $acctoutputoctets = $user->latestUsage?->acctoutputoctets ?? 0;
                            $totalBytes = $acctinputoctets + $acctoutputoctets;
                            $totalUsage = formatBytesAuto($totalBytes);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-left border-b border-gray-200 text-gray-600">{{ $users->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200 text-gray-700">{{ trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? '')) ?: '-' }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200 font-medium text-gray-900">{{ $user->username }}</td>
                            <td class="px-4 py-3 text-left border-b border-gray-200 text-gray-600">
                                <span class="password-cell cursor-pointer text-blue-500 hover:text-blue-700 font-mono text-sm" onclick="showPassword('{{ $user->value }}')" title="Click to view password" data-password="{{ $user->value }}">
                                    <i class="fas fa-eye-slash mr-1 password-icon"></i><span class="password-text">••••••••</span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                @if($user->groupname)
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-md text-xs font-medium">
                                    {{ $user->groupname }}
                                </span>
                                @else
                                <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                <span class="text-sm font-mono text-gray-700">
                                    {{ $framedipaddress }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                <span class="text-sm font-bold text-gray-700">
                                    {{ $totalUsage['formatted'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-left border-b border-gray-200">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('users.show', $user->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-green-100 text-green-600 hover:bg-green-200 transition-colors border border-green-200" title="View Usage">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors border border-blue-200" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-red-100 text-red-600 hover:bg-red-200 transition-colors border border-red-200" title="Delete" onclick="confirmDelete({{ $user->id }})">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($users->isEmpty())
                        <tr>
                            <td colspan="7" class="px-4 py-3 text-left border-b border-gray-200">
                                <div class="flex flex-col items-center justify-center h-48 text-gray-400 text-center">
                                    <i class="fas fa-users text-3xl mb-3 opacity-50"></i>
                                    <p>No users found</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($users->hasPages() || $users->total() > 0)
            <div class="border-t border-gray-200 p-4 flex-shrink-0 bg-white">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <p class="text-sm text-gray-500 m-0">
                        Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} results
                    </p>
                    
                    @if($users->hasPages())
                    <div class="flex items-center gap-1 flex-wrap">
                        {{-- Previous Page --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ $users->previousPageUrl() ? $users->previousPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 {{ $users->onFirstPage() ? 'bg-gray-50 text-gray-300 border-gray-200 cursor-not-allowed hover:bg-gray-50 hover:text-gray-300 hover:border-gray-200' : '' }}">
                                <i class="fas fa-chevron-left text-xs"></i>
                                <span class="ml-1 hidden sm:inline">Previous</span>
                            </a>
                        </div>
                        
                        {{-- Page Numbers --}}
                        @php
                            $currentPage = $users->currentPage();
                            $lastPage = $users->lastPage();
                            $startPage = max(1, $currentPage - 1);
                            $endPage = min($lastPage, $startPage + 2);
                            
                            if ($endPage - $startPage < 2) {
                                $startPage = max(1, $endPage - 2);
                            }
                        @endphp
                        
                        {{-- First Page if not in range --}}
                        @if($startPage > 1)
                            <a href="{{ $users->url(1) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50">
                                1
                            </a>
                            @if($startPage > 2)
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 text-sm text-gray-500">...</span>
                            @endif
                        @endif
                        
                        {{-- Page Numbers --}}
                        @for($page = $startPage; $page <= $endPage; $page++)
                            <a href="{{ $users->url($page) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline {{ $page == $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border border-gray-300 bg-white text-gray-700 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50' }}">
                                {{ $page }}
                            </a>
                        @endfor
                        
                        {{-- Last Page if not in range --}}
                        @if($endPage < $lastPage)
                            @if($endPage < $lastPage - 1)
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 text-sm text-gray-500">...</span>
                            @endif
                            <a href="{{ $users->url($lastPage) . '&' . http_build_query(request()->except('page')) }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline {{ $lastPage == $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border border-gray-300 bg-white text-gray-700 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50' }}">
                                {{ $lastPage }}
                            </a>
                        @endif
                        
                        {{-- Next Page --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ $users->nextPageUrl() ? $users->nextPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" 
                               class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-md text-sm font-medium no-underline border border-gray-300 bg-white text-gray-700 transition-all hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 {{ !$users->hasMorePages() ? 'bg-gray-50 text-gray-300 border-gray-200 cursor-not-allowed hover:bg-gray-50 hover:text-gray-300 hover:border-gray-200' : '' }}">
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
        let passwordsVisible = false;

        function toggleAllPasswords() {
            passwordsVisible = !passwordsVisible;
            const btn = document.getElementById('togglePasswordBtn');
            const cells = document.querySelectorAll('.password-cell');
            
            cells.forEach(cell => {
                const icon = cell.querySelector('.password-icon');
                const text = cell.querySelector('.password-text');
                const password = cell.dataset.password;
                
                if (passwordsVisible) {
                    icon.className = 'fas fa-eye mr-1 password-icon';
                    text.textContent = password;
                } else {
                    icon.className = 'fas fa-eye-slash mr-1 password-icon';
                    text.textContent = '••••••••';
                }
            });
            
            // Update button text dan icon
            if (passwordsVisible) {
                btn.innerHTML = '<i class="fas fa-eye text-xs"></i><span>Hide All Passwords</span>';
                btn.classList.remove('bg-yellow-500', 'hover:bg-yellow-600');
                btn.classList.add('bg-orange-500', 'hover:bg-orange-600');
            } else {
                btn.innerHTML = '<i class="fas fa-eye-slash text-xs"></i><span>View All Passwords</span>';
                btn.classList.remove('bg-orange-500', 'hover:bg-orange-600');
                btn.classList.add('bg-yellow-500', 'hover:bg-yellow-600');
            }
        }

        function confirmDelete(userId) {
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
                    document.getElementById('delete-form-' + userId).submit();
                }
            })
        }

        function showPassword(password) {
            Swal.fire({
                title: 'User Password',
                text: password,
                icon: 'info',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6',
                didOpen: () => {
                    // Add copy button to the modal
                    const copyBtn = Swal.getConfirmButton();
                    copyBtn.insertAdjacentHTML('beforebegin', `
                        <button class="swal2-confirm swal2-styled" style="margin-right: 10px;" onclick="copyToClipboard('${password}')">
                            <i class="fas fa-copy mr-2"></i>Copy
                        </button>
                    `);
                }
            });
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    title: 'Copied!',
                    text: 'Password copied to clipboard',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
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