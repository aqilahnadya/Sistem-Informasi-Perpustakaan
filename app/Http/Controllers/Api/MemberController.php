<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Member::all()], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => 'required|string|unique:members,member_code',
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $member = Member::create($validated);
        return response()->json(['message' => 'Anggota didaftarkan', 'data' => $member], 201);
    }

    public function show($id)
    {
        $member = Member::find($id);
        if (!$member) return response()->json(['message' => 'Anggota tidak ditemukan'], 404);
        return response()->json(['data' => $member], 200);
    }

    public function update(Request $request, $id)
    {
        $member = Member::find($id);
        if (!$member) return response()->json(['message' => 'Anggota tidak ditemukan'], 404);

        $validated = $request->validate([
            'member_code' => 'required|string|unique:members,member_code,' . $id,
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $member->update($validated);
        return response()->json(['message' => 'Data anggota diperbarui', 'data' => $member], 200);
    }

    public function destroy($id)
    {
        $member = Member::find($id);
        if (!$member) return response()->json(['message' => 'Anggota tidak ditemukan'], 404);

        $member->delete();
        return response()->json(['message' => 'Anggota dihapus'], 200);
    }
}