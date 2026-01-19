<?php

namespace App\Http\Controllers;

use App\Models\Nas;
use Illuminate\Http\Request;

class NasController extends Controller
{
    public function index(Request $request)
    {
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $search = $request->get('search');
        $perPage = 10;

        // Validasi kolom agar aman
        $allowedSorts = ['nasname', 'shortname', 'type', 'secret', 'description', 'id'];
        $sortBy = in_array($sortBy, $allowedSorts) ? $sortBy : 'id';
        $sortOrder = $sortOrder === 'desc' ? 'desc' : 'asc';

        $query = Nas::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nasname', 'like', "%{$search}%")
                  ->orWhere('shortname', 'like', "%{$search}%");
            });
        }

        $nasList = $query->orderBy($sortBy, $sortOrder)->paginate($perPage)->withQueryString();

        return view('nas.index', compact('nasList', 'sortBy', 'sortOrder', 'search'));
    }

    public function export(Request $request)
    {
        $search = $request->get('search');
        $query = Nas::query();

        // Terapkan filter pencarian yang sama dengan index
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nasname', 'like', "%{$search}%")
                  ->orWhere('shortname', 'like', "%{$search}%");
            });
        }

        $nasList = $query->get();
        $filename = "nas_data_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'IP Address', 'Shortname', 'Type', 'Secret', 'Description', 'Ports', 'Server', 'Community'];

        $callback = function() use($nasList, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($nasList as $nas) {
                fputcsv($file, [$nas->id, $nas->nasname, $nas->shortname, $nas->type, $nas->secret, $nas->description, $nas->ports, $nas->server, $nas->community]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');

        // Skip header row
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            // Pastikan row memiliki jumlah kolom yang cukup (minimal sampai secret)
            if (count($row) < 5) continue;

            Nas::create([
                'nasname'     => $row[1], // Skip ID (index 0)
                'shortname'   => $row[2],
                'type'        => $row[3],
                'secret'      => $row[4],
                'description' => $row[5] ?? null,
                'ports'       => $row[6] ?? null,
                'server'      => $row[7] ?? null,
                'community'   => $row[8] ?? null,
            ]);
        }

        fclose($handle);

        return redirect()->route('nas.index')->with('success', 'Data NAS berhasil diimport.');
    }

    public function create()
    {
        return view('nas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nasname' => 'required',
            'shortname' => 'required',
            'type' => 'required',
            'secret' => 'required',
        ]);

        Nas::create($request->all());

        return redirect()->route('nas.index')->with('success', 'NAS Device berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $nas = Nas::findOrFail($id);
        return view('nas.edit', compact('nas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nasname' => 'required',
            'shortname' => 'required',
            'type' => 'required',
            'secret' => 'required',
        ]);

        $nas = Nas::findOrFail($id);
        $nas->update($request->all());

        return redirect()->route('nas.index')->with('success', 'NAS Device berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nas = Nas::findOrFail($id);
        $nas->delete();

        return redirect()->route('nas.index')->with('success', 'NAS Device berhasil dihapus.');
    }
}