<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // GET /members — list + search by name or member code
    public function index(Request $request)
    {
        $search = $request->query('q');

        $members = Member::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'ILIKE', "%{$search}%")
                      ->orWhereRaw("CONCAT('MEM-', LPAD(member_id::text, 4, '0')) ILIKE ?", ["%{$search}%"]);
                });
            })
            ->orderBy('member_id')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    // GET /members/create — empty form
    public function create()
    {
        return view('members.create');
    }

    // POST /members — save new member
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'max:100'],
            'email'     => ['nullable', 'email', 'max:100', Rule::unique('members', 'email')],
            'phone'     => ['nullable', 'max:20'],
            'address'   => ['nullable'],
            'joined_at' => ['required', 'date', 'before_or_equal:today'],
        ], [], [
            'full_name' => 'name',
            'joined_at' => 'joined date',
        ]);

        $member = Member::create($data);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$member->full_name}\" ({$member->code}) added");
    }
}