<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create', [
            'member' => new Member(['status' => 'active']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $this->attachLoginUser($request, $data);

        Member::create($data);

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $this->validatedData($request, $member);
        $this->attachLoginUser($request, $data, $member);

        $member->update($data);

        return redirect()->route('members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        if ($member->transactions()->where('status', 'issued')->exists()) {
            return back()->with('error', 'This member has an active borrowed book and cannot be deleted.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }

    private function validatedData(Request $request, ?Member $member = null): array
    {
        $memberId = $member?->id ?? 'NULL';

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', "unique:members,email,{$memberId}"],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);
    }

    private function attachLoginUser(Request $request, array &$data, ?Member $member = null): void
    {
        if (! $request->boolean('create_login') || empty($data['email'])) {
            return;
        }

        $user = User::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'role' => 'member',
                'password' => 'password',
            ]
        );

        if ($member && $member->user_id && $member->user_id !== $user->id) {
            return;
        }

        $data['user_id'] = $user->id;
    }
}
