<?php

namespace App\Http\Controllers;

use App\Models\RadCheck;
use App\Models\RadUserGroup;
use App\Models\RadAcct;
use App\Models\RadGroupReply;
use App\Models\UserInfo;
use App\Models\UserBillInfo;
use Illuminate\Http\Request;

class RadiusUserController extends Controller
{
    public function index(Request $request)
    {
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'desc');
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search');

        $query = RadCheck::query();
        
        // Join dengan radusergroup untuk mendapatkan nama profile/group
        $query->leftJoin('radusergroup', 'radcheck.username', '=', 'radusergroup.username')
              ->leftJoin('userinfo', 'radcheck.username', '=', 'userinfo.username')
              ->select('radcheck.*', 'radusergroup.groupname', 'userinfo.department', 'userinfo.firstname', 'userinfo.lastname');

        // Mirip daloRADIUS, kita filter berdasarkan atribut password untuk melist "User"
        // Ini menghindari duplikasi jika user memiliki banyak atribut lain
        $query->whereIn('radcheck.attribute', ['Cleartext-Password', 'User-Password', 'MD5-Password']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('radcheck.username', 'like', "%{$search}%")
                  ->orWhere('userinfo.firstname', 'like', "%{$search}%")
                  ->orWhere('userinfo.lastname', 'like', "%{$search}%");
            });
        }
        
        // Pastikan sort by menggunakan tabel radcheck jika kolomnya ambigu
        if ($sortBy == 'groupname') {
            $sortColumn = 'radusergroup.groupname';
        } elseif ($sortBy == 'department') {
            $sortColumn = 'userinfo.department';
        } elseif ($sortBy == 'firstname') {
            $sortColumn = 'userinfo.firstname';
        } elseif ($sortBy == 'framedipaddress' || $sortBy == 'total_usage') {
            // framedipaddress dan total_usage ada di radacct table, tidak bisa sort langsung
            // Default sort by id
            $sortColumn = 'radcheck.id';
        } else {
            $sortColumn = 'radcheck.' . $sortBy;
        }

        $users = $query->orderBy($sortColumn, $sortOrder)
            ->paginate($perPage == 'all' ? 1000 : $perPage)
            ->withQueryString();
        
        // Eager load latestUsage relationship
        $users->load('latestUsage');

        return view('users.index', compact('users', 'sortBy', 'sortOrder'));
    }

    public function create()
    {
        // Ambil daftar profile (group) yang tersedia
        $profiles = RadGroupReply::select('groupname')->distinct()->get();
        return view('users.create', compact('profiles'));
    }

    public function show($id)
    {
        $user = RadCheck::with('latestUsage')->findOrFail($id);
        
        // Ambil data usage terbaru untuk user ini
        $usageData = RadAcct::where('username', $user->username)
                            ->orderBy('acctstarttime', 'desc')
                            ->limit(30)
                            ->get();
        
        // Ambil data profile dan userinfo
        $userProfile = RadUserGroup::where('username', $user->username)->first();
        $userInfo = UserInfo::where('username', $user->username)->first();
        
        return view('users.view', compact('user', 'usageData', 'userProfile', 'userInfo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // Validasi username unik di radcheck agar tidak duplikat saat create user baru
            'username' => 'required|string|max:64|unique:radcheck,username',
            'groupname' => 'required|string', // Validasi Profile
            'value' => 'required|string',
            'firstname' => 'nullable|string|max:200',
            'lastname' => 'nullable|string|max:200',
            'department' => 'nullable|string|max:200',
            'notes' => 'nullable|string|max:200',
        ]);

        // Logika insert mirip mng-new.php
        RadCheck::create([
            'username' => $request->username,
            'attribute' => 'Cleartext-Password', // Default attribute
            'op' => ':=',
            'value' => $request->value,
        ]);
        
        // Simpan ke radusergroup
        RadUserGroup::create([
            'username' => $request->username,
            'groupname' => $request->groupname,
            'priority' => 0
        ]);

        // Simpan ke userinfo
        UserInfo::create([
            'username' => $request->username,
            'firstname' => $request->firstname ?? '',
            'lastname' => $request->lastname ?? '',
            'department' => $request->department ?? '',
            'notes' => $request->notes ?? '',
            'creationdate' => now(),
            'creationby' => auth()->user()->name ?? 'administrator',
            'updatedate' => now(),
            'updateby' => auth()->user()->name ?? 'administrator',
        ]);

        // Simpan ke userbillinfo (Formalitas)
        UserBillInfo::create([
            'username' => $request->username,
            'lead' => 'Internet',
            'creditcardtype' => 'Other',
            'creationdate' => now(),
            'creationby' => auth()->user()->name ?? 'administrator',
            'updatedate' => now(),
            'updateby' => auth()->user()->name ?? 'administrator',
            'lastbill' => now(),
            'nextbill' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'Radius User created successfully.');
    }

    public function edit($id)
    {
        $user = RadCheck::findOrFail($id);
        
        // Ambil profile user saat ini
        $currentProfile = RadUserGroup::where('username', $user->username)->value('groupname');
        
        // Ambil daftar profile
        $profiles = RadGroupReply::select('groupname')->distinct()->get();
        
        // Ambil data userinfo
        $userInfo = UserInfo::where('username', $user->username)->first();
        
        return view('users.edit', compact('user', 'profiles', 'currentProfile', 'userInfo'));
    }

    public function update(Request $request, $id)
    {
        $user = RadCheck::findOrFail($id);
        $oldUsername = $user->username;
        
        $request->validate([
            'username' => 'required|string|max:64',
            'groupname' => 'required|string',
            'value' => 'required|string',
            'firstname' => 'nullable|string|max:200',
            'lastname' => 'nullable|string|max:200',
            'department' => 'nullable|string|max:200',
            'notes' => 'nullable|string|max:200',
        ]);

        // Update data user
        $user->update([
            'username' => $request->username,
            'attribute' => 'Cleartext-Password',
            'op' => ':=',
            'value' => $request->value,
        ]);
        
        // Update radusergroup
        // Kita gunakan updateOrCreate atau delete-insert untuk menangani perubahan username
        RadUserGroup::where('username', $oldUsername)->delete();
        
        RadUserGroup::create([
            'username' => $request->username,
            'groupname' => $request->groupname,
            'priority' => 0
        ]);

        // Update userinfo
        $userInfo = UserInfo::where('username', $oldUsername)->first();
        if ($userInfo) {
            $userInfo->update([
                'username' => $request->username,
                'firstname' => $request->firstname ?? '',
                'lastname' => $request->lastname ?? '',
                'department' => $request->department ?? '',
                'notes' => $request->notes ?? '',
                'updatedate' => now(),
                'updateby' => auth()->user()->name ?? 'administrator',
            ]);
        } else {
            // Create if not exists (fallback)
            UserInfo::create([
                'username' => $request->username,
                'firstname' => $request->firstname ?? '',
                'lastname' => $request->lastname ?? '',
                'department' => $request->department ?? '',
                'notes' => $request->notes ?? '',
                'creationdate' => now(),
                'creationby' => auth()->user()->name ?? 'administrator',
                'updatedate' => now(),
                'updateby' => auth()->user()->name ?? 'administrator',
            ]);
        }

        // Update userbillinfo username if changed
        if ($oldUsername !== $request->username) {
            UserBillInfo::where('username', $oldUsername)->update(['username' => $request->username]);
        }

        return redirect()->route('users.index')->with('success', 'Radius User updated successfully.');
    }

    public function destroy($id)
    {
        $user = RadCheck::findOrFail($id);
        $username = $user->username;
        
        // Hapus semua record terkait username ini di radcheck (membersihkan atribut lain juga)
        // Ini perilaku standar daloRADIUS saat menghapus user
        RadCheck::where('username', $username)->delete();
        
        // Hapus juga dari radusergroup
        RadUserGroup::where('username', $username)->delete();

        // Hapus dari userinfo dan userbillinfo
        UserInfo::where('username', $username)->delete();
        UserBillInfo::where('username', $username)->delete();

        // Hapus usage data (log) yang berkaitan dengan user di tabel radacct
        RadAcct::where('username', $username)->delete();

        return redirect()->route('users.index')->with('success', 'Radius User deleted successfully.');
    }

    public function export(Request $request)
    {
        $search = $request->get('search');
        
        $query = RadCheck::query();
        
        $query->leftJoin('radusergroup', 'radcheck.username', '=', 'radusergroup.username')
              ->leftJoin('userinfo', 'radcheck.username', '=', 'userinfo.username')
              ->select(
                  'radcheck.username', 
                  'radcheck.value as password', 
                  'radusergroup.groupname', 
                  'userinfo.firstname', 
                  'userinfo.lastname', 
                  'userinfo.department', 
                  'userinfo.notes'
              );

        $query->whereIn('radcheck.attribute', ['Cleartext-Password', 'User-Password', 'MD5-Password']);

        if ($search) {
            $query->where('radcheck.username', 'like', "%{$search}%");
        }

        $users = $query->get();
        $filename = "radius_users_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Username', 'Password', 'Profile', 'First Name', 'Last Name', 'Department', 'Notes'];

        $callback = function() use($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->username,
                    $user->password,
                    $user->groupname,
                    $user->firstname,
                    $user->lastname,
                    $user->department,
                    $user->notes
                ]);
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
            // CSV Columns: Username, Password, Profile, First Name, Last Name, Department, Notes
            if (count($row) < 3) continue; 

            $username = trim($row[0]);
            $password = trim($row[1]);
            $groupname = trim($row[2]);
            $firstname = isset($row[3]) ? trim($row[3]) : '';
            $lastname = isset($row[4]) ? trim($row[4]) : '';
            $department = isset($row[5]) ? trim($row[5]) : '';
            $notes = isset($row[6]) ? trim($row[6]) : '';

            if (empty($username) || empty($password) || empty($groupname)) continue;

            // 1. RadCheck
            RadCheck::where('username', $username)
                    ->whereIn('attribute', ['Cleartext-Password', 'User-Password', 'MD5-Password'])
                    ->delete();

            RadCheck::create([
                'username' => $username,
                'attribute' => 'Cleartext-Password',
                'op' => ':=',
                'value' => $password,
            ]);

            // 2. RadUserGroup
            RadUserGroup::where('username', $username)->delete();
            RadUserGroup::create([
                'username' => $username,
                'groupname' => $groupname,
                'priority' => 0
            ]);

            // 3. UserInfo
            $now = now();
            $admin = auth()->user()->name ?? 'administrator';
            
            $userInfo = UserInfo::where('username', $username)->first();
            if ($userInfo) {
                $userInfo->update([
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'department' => $department,
                    'notes' => $notes,
                    'updatedate' => $now,
                    'updateby' => $admin,
                ]);
            } else {
                UserInfo::create([
                    'username' => $username,
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'department' => $department,
                    'notes' => $notes,
                    'creationdate' => $now,
                    'creationby' => $admin,
                    'updatedate' => $now,
                    'updateby' => $admin,
                ]);
            }

            // 4. UserBillInfo
            $billInfo = UserBillInfo::where('username', $username)->first();
            if (!$billInfo) {
                UserBillInfo::create([
                    'username' => $username,
                    'lead' => 'Internet',
                    'creditcardtype' => 'Other',
                    'creationdate' => $now,
                    'creationby' => $admin,
                    'updatedate' => $now,
                    'updateby' => $admin,
                    'lastbill' => $now,
                    'nextbill' => $now,
                ]);
            }
        }

        fclose($handle);

        return redirect()->route('users.index')->with('success', 'Users imported successfully.');
    }

    public function checkUsername(Request $request)
    {
        $username = $request->query('username');
        $exists = RadCheck::where('username', $username)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function getUsageDetails(Request $request)
    {
        $username = $request->query('username');
        $usage = RadAcct::where('username', $username)
                        ->orderBy('radacctid', 'desc')
                        ->first();
        
        // Return empty object if no data found to handle gracefully in frontend
        return response()->json($usage ?? []);
    }
}