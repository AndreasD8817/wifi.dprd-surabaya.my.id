@extends('layouts.app')

@section('title', 'Connection Logs')

@section('content')
    <style>
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin: 0 auto;
            max-width: 100%;
        }
        
        .table-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .search-form {
            display: flex;
            gap: 8px;
        }
        
        .search-input {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            min-width: 250px;
        }
        
        .search-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        
        th, td {
            padding: 16px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        th {
            background-color: #f8fafc;
            font-weight: 600;
            color: var(--text-light);
            font-size: 0.875rem;
        }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-accept {
            background-color: #dcfce7;
            color: #16a34a;
        }
        
        .status-reject {
            background-color: #fee2e2;
            color: #ef4444;
        }
        
        .pagination-container {
            padding: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        /* Pagination styling fix */
        .pagination-container nav {
            display: flex;
            justify-content: center;
        }
        
        @media (max-width: 768px) {
            .table-header {
                flex-direction: column;
                align-items: stretch;
            }
            .search-input {
                width: 100%;
                min-width: 0;
            }
        }
    </style>

    <div class="table-container">
        <div class="table-header">
            <h3>Connection Logs (radpostauth)</h3>
            
            <form action="{{ route('radpostauth.index') }}" method="GET" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Search Username or Reply..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Reply</th>
                        <th>Auth Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td><strong>{{ $log->username }}</strong></td>
                        <td>{{ $log->pass ?: '-' }}</td>
                        <td>
                            <span class="status-badge {{ $log->reply == 'Access-Accept' ? 'status-accept' : 'status-reject' }}">
                                {{ $log->reply }}
                            </span>
                        </td>
                        <td>{{ $log->authdate->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    @endforeach
                    @if($logs->isEmpty())
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-light);">No logs found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="pagination-container">
            {{ $logs->links() }}
        </div>
    </div>
@endsection