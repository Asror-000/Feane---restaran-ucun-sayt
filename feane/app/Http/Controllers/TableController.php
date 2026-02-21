<?php

namespace App\Http\Controllers;
use App\Models\DiningTable;

use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tables = DiningTable::all();
        return view('admin.tables.index', compact('tables'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tables.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $requestData = $request->validate([
            'capacity' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1'
        ],[
            'capacity.required' => 'Stol nechta insonga moajalganini kiriting',
            'capacity.integer' => 'Stol nechta insonga moajalganini sonlar orqali kiriting',
            'capacity.min' => "Stol kamida 1ta odamga moajalgan bol'ishi kerak",

            'quantity.required' => 'Stol sonini kiriting',
            'quantity.integer' => 'Stol sonini sonlar orqali kiriting',
            'quantity.min' => "Stol sonini kamida 1ta bo'lishi kerak",

        ]);

        DiningTable::create($request->only('capacity','quantity'));

        return redirect()->route('admin.tables.index')->with('success','Stol qo‘shildi');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $table = DiningTable::findOrFail($id);

        return view('admin.tables.edit', compact('table'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $requestData = $request->validate([
            'capacity' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1'
        ],[
            'capacity.required' => 'Stol nechta insonga moajalganini kiriting',
            'capacity.integer' => 'Stol nechta insonga moajalganini sonlar orqali kiriting',
            'capacity.min' => "Stol kamida 1ta odamga moajalgan bol'ishi kerak",

            'quantity.required' => 'Stol sonini kiriting',
            'quantity.integer' => 'Stol sonini sonlar orqali kiriting',
            'quantity.min' => "Stol sonini kamida 1ta bo'lishi kerak",

        ]);

        $table = DiningTable::findOrFail($id);

        $table->update($requestData);

        return redirect()->route('admin.tables.index')->with('success','Stol tahrirlandi');
    }

    /**
     * Remove the specified resource from storage.
     */

public function destroy($id)
{
    $table = DiningTable::findOrFail($id);
    $table->delete();

    return redirect()->back()->with('success', 'Stol o‘chirildi');
}

}
