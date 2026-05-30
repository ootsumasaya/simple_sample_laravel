<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserMemoRequest;
use App\Http\Requests\UpdateUserMemoRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\UserMemo;

class UserMemoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $memos = $user->user_memos;
        return view('user_memo.index', [
            'user' => $user,
            'memos' => $memos,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user_memo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserMemoRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        UserMemo::create($validated);
        return redirect()->route('user_memo.index')->with('success', 'Memo created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(UserMemo $userMemo)
    {
        return view('user_memo.show', [
            'userMemo' => $userMemo,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserMemo $userMemo)
    {
        return view('user_memo.edit',[
            'userMemo' => $userMemo,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserMemoRequest $request, UserMemo $userMemo)
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        $userMemo->update($validated);
        return redirect()->route('user_memo.index')->with('success', 'Memo updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserMemo $userMemo)
    {
        $userMemo->delete();
        return redirect()->route('user_memo.index')->with('success', 'Memo deleted successfully');
    }
}
