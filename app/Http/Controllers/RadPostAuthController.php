<?php

namespace App\Http\Controllers;

use App\Models\RadPostAuth;
use Illuminate\Http\Request;

class RadPostAuthController extends Controller
{
    public function index(Request $request)
    {
        $sortBy = $request->get('sort_by', 'authdate');
        $sortOrder = $request->get('sort_order', 'desc');
        $search = $request->get('search');
        $perPageInput = $request->input('per_page', 10);

        // Validasi kolom agar aman
        $allowedSorts = ['username', 'pass', 'reply', 'authdate', 'id'];
        $sortBy = in_array($sortBy, $allowedSorts) ? $sortBy : 'authdate';
        $sortOrder = $sortOrder === 'asc' ? 'asc' : 'desc';

        $query = RadPostAuth::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('reply', 'like', "%{$search}%");
            });
        }

        if ($perPageInput === 'all') {
            $perPage = 999999; // Angka besar untuk memuat "semua" data
        } else {
            $perPage = (int)$perPageInput;
            if ($perPage <= 0) $perPage = 10;
        }

        $logs = $query->orderBy($sortBy, $sortOrder)->paginate($perPage)->withQueryString();

        return view('radpostauth.index', compact('logs', 'search', 'sortBy', 'sortOrder'));
    }
}