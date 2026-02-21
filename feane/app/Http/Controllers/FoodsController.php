<?php

namespace App\Http\Controllers;

use App\Models\Foods;
use App\Models\Category;
use Illuminate\Http\Request;

class FoodsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Foods::all();
        return view('admin.foods.index',compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.foods.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $requestData = $request->validate([
        'name'        => 'required|string|min:2|max:255',
        'description' => 'required|string|min:2|max:455',
        'price'       => 'required|integer|min:1|max:100000000',
        'category_id' => 'required|integer|exists:categories,id',
        'discount'    => 'nullable|integer|min:0|max:100',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ],[
        'name.required' => 'Ovqat nomini kiriting',
        'name.min' => 'Ovqat nomi kamida 2ta belgidan boshlanishi kerak',
        'name.max' => "Ovqat nomi ko'pi bilan 255ta belgidan iborat kerak",

        'description.required' =>'Ovqat haqida malumot kiriting',
        'description.min' =>"Ovqat haqida malumot kamida 2ta belgidan iborat bo'lishi kiriting",
        'description.max' =>"Ovqat haqida malumot ko'pibilan 455ta belgidan iborat bo'lishi kiriting",

        'price.required' => 'Ovqat narxini kiriting',
        'price.integer' => 'Ovqat narxini sonlarada kiriting',
        'price.min' => 'Ovqat narxi kamida 2ta belgidan boshlanishi kerak',
        'price.max' => "Ovqat narxi ko'pi bilan 255ta belgidan iborat kerak",

        'discount.integer' => "Ovqatni chegirma naxini foyizda kiriting",
        'discount.min' => "Ovqatni chegirma naxini kamida 0% foyizda bolishi kerak",
        'discount.max' => "Ovqatni chegirma naxini ko'pibilan 100% foyizda bolishi kerak",
        
        'image.image' => 'Fayl faqat rasm formatida kiritilishi kerak',
        'image.mimes' => "Rasm faqat 'jpeg,png,jpg,gif' formatlarida kiritilishi kerak",
        'image.max' => 'Rasm 2mb dan oshmasligi kerak',
    ]);



        
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = rand().'.'.$file->extension();
            $file->move(public_path('temp/images/'),$filename);

            $requestData['image'] = $filename;
        }

        
        $requestData['slug'] = \Str::slug($request->name);

        Foods::create($requestData);

        return redirect()->route('admin.foods.index')->with('success','Menuga yangi ovqat qoshildi');

        
    }

    /**
     * Display the specified resource.
     */
    public function show(Foods $foods)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Foods $food)
    {
        $categories = Category::all();
        return view('admin.foods.edit',compact('food','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Foods $food)
{
    $requestData = $request->validate([
        'name'        => 'required|string|min:2|max:255',
        'description' => 'required|string|min:2|max:455',
        'price'       => 'required|integer|min:1|max:100000000',
        'category_id' => 'required|integer|exists:categories,id',
        'discount'    => 'nullable|integer|min:0|max:100',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ],[
        'name.required' => 'Ovqat nomini kiriting',
        'name.min' => 'Ovqat nomi kamida 2ta belgidan boshlanishi kerak',
        'name.max' => "Ovqat nomi ko'pi bilan 255ta belgidan iborat kerak",

        'description.required' =>'Ovqat haqida malumot kiriting',
        'description.min' =>"Ovqat haqida malumot kamida 2ta belgidan iborat bo'lishi kiriting",
        'description.max' =>"Ovqat haqida malumot ko'pibilan 455ta belgidan iborat bo'lishi kiriting",

        'price.required' => 'Ovqat narxini kiriting',
        'price.integer' => 'Ovqat narxini sonlarada kiriting',
        'price.min' => 'Ovqat narxi kamida 2ta belgidan boshlanishi kerak',
        'price.max' => "Ovqat narxi ko'pi bilan 255ta belgidan iborat kerak",

        'discount.integer' => "Ovqatni chegirma naxini foyizda kiriting",
        'discount.min' => "Ovqatni chegirma naxini kamida 0% foyizda bolishi kerak",
        'discount.max' => "Ovqatni chegirma naxini ko'pibilan 100% foyizda bolishi kerak",
        
        'image.image' => 'Fayl faqat rasm formatida kiritilishi kerak',
        'image.mimes' => "Rasm faqat 'jpeg,png,jpg,gif' formatlarida kiritilishi kerak",
        'image.max' => 'Rasm 2mb dan oshmasligi kerak',
    ]);

    // 🔹 Slug
    $requestData['slug'] = \Str::slug($request->name);

    // 🔹 Agar yangi rasm kelsa
    if ($request->hasFile('image')) {

        // eski rasmni o‘chiramiz
        if ($food->image) {
            $image_path = public_path('temp/images/'.$food->image);
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        // yangi rasm
        $file = $request->file('image');
        $filename = time().'.'.$file->extension();
        $file->move(public_path('temp/images'), $filename);

        $requestData['image'] = $filename;
    }

    // 🔹 Update
    $food->update($requestData);

    return redirect()
        ->route('admin.foods.index')
        ->with('success', 'Menudagi ovqat o‘zgartirildi');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Foods $food)
    {
        $food->delete();

        return redirect()->back();
    }
}
