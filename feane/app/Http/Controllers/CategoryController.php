<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name'=>'required|string|min:2|max:255',
        ],[
            'name.required' =>'Kategoriya nomini kiriting',
            'name.min' =>'Kategoriya nomi kamida 2ta belgidan boshlanishi kerak',
            'name.max' =>"Kategoriya nomi ko'pi bilan 255ta belgidan iborat kerak",
        ]);

        $requestData['slug'] = \Str::slug($request->name);

        Category::create($requestData);

        return redirect()->route('admin.categories.index')->with('success', 'Yangi kategoriya qoshildi');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $requestData = $request->validate([
            'name'=>'required|string|min:2|max:255',
        ],[
            'name.required' =>'Kategoriya nomini kiriting',
            'name.min' =>'Kategoriya nomi kamida 2ta belgidan boshlanishi kerak',
            'name.max' =>"Kategoriya nomi ko'pi bilan 255ta belgidan iborat kerak",
        ]);

        $requestData['slug'] = \Str::slug($request->name);

        $category->update($requestData);

        return redirect()->route('admin.categories.index')->with('success', 'Yangi kategoriya tahrirlandi');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->back()->with('success', 'Yangi kategoriya ochirildi');
    }
}
