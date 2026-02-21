<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foods;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('query', ''));

        $foods = Foods::with('category')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('price', 'like', "%{$query}%")
                  ->orWhere('discount', 'like', "%{$query}%")
                  ->orWhereHas('category', function ($cq) use ($query) {
                      $cq->where('name', 'like', "%{$query}%");
                  });
            })
            ->get();

        return view('search.results', compact('query', 'foods'));
    }
}
