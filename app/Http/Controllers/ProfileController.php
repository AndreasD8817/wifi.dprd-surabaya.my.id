<?php

namespace App\Http\Controllers;

use App\Models\RadGroupReply;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'desc');
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search');

        $query = RadGroupReply::query();

        if ($search) {
            $query->where('groupname', 'like', "%{$search}%")
                  ->orWhere('value', 'like', "%{$search}%");
        }

        $profiles = $query->orderBy($sortBy, $sortOrder)
            ->paginate($perPage == 'all' ? 1000 : $perPage)
            ->withQueryString();

        return view('profiles.index', compact('profiles', 'sortBy', 'sortOrder'));
    }

    public function create()
    {
        return view('profiles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'groupname' => 'required|string|max:64|unique:radgroupreply,groupname',
            'value' => 'required|string|max:253',
        ]);

        RadGroupReply::create([
            'groupname' => $request->groupname,
            'attribute' => 'Mikrotik-Group',
            'op' => ':=',
            'value' => $request->value,
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile created successfully.');
    }

    public function edit($id)
    {
        $profile = RadGroupReply::findOrFail($id);
        return view('profiles.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = RadGroupReply::findOrFail($id);
        $request->validate([
            'groupname' => [
                'required',
                'string',
                'max:64',
                Rule::unique('radgroupreply')->ignore($profile->id),
            ],
            'value' => 'required|string|max:253',
        ]);

        $profile->update([
            'groupname' => $request->groupname,
            'value' => $request->value,
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile updated successfully.');
    }

    public function destroy($id)
    {
        $profile = RadGroupReply::findOrFail($id);
        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'Profile deleted successfully.');
    }

    public function export(Request $request)
    {
        $search = $request->get('search');
        $query = RadGroupReply::query();

        if ($search) {
            $query->where('groupname', 'like', "%{$search}%")
                  ->orWhere('value', 'like', "%{$search}%");
        }

        $profiles = $query->get();
        $filename = "radius_profiles_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['groupname', 'value', 'attribute', 'op'];

        $callback = function() use($profiles, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($profiles as $profile) {
                fputcsv($file, [$profile->groupname, $profile->value, $profile->attribute, $profile->op]);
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

        fgetcsv($handle); // Skip header

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2 || empty(trim($row[0])) || empty(trim($row[1]))) continue;

            RadGroupReply::updateOrCreate(
                ['groupname' => trim($row[0])],
                [
                    'value' => trim($row[1]),
                    'attribute' => isset($row[2]) && !empty(trim($row[2])) ? trim($row[2]) : 'Mikrotik-Group',
                    'op' => isset($row[3]) && !empty(trim($row[3])) ? trim($row[3]) : ':=',
                ]
            );
        }

        fclose($handle);

        return redirect()->route('profiles.index')->with('success', 'Profiles imported successfully.');
    }
}