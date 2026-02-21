<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::all();
        return view('admin.comments.index',compact('comments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'comment' => 'required|string|min:5|max:500',
        ],[
            'comment.required' => 'Izofni kiriting',
            'comment.min' => "Izofni kamida 5ta belgidan iborat bo'lishi kerak",
            'comment.max' => "Izofni ko'pibilan 500ta belgidan iborat bo'lishi kerak",
        ]);

        $user = Auth::user();

        Comment::create([
            'user_id' => $user->id,
            'email'   => $user->email,
            'phone'   => $user->phone,
            'name'    => $user->name,
            'image'   => $user->image, // 👈 RASM AUTH'DAN OLINDI
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Komment yuborildi');
    }


    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->back();
    }
}
