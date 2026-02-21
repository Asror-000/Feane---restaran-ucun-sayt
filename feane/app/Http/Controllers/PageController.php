<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foods;
use App\Models\Category;
use App\Models\Comment;
use App\Models\DiningTable;

class PageController extends Controller
{
    public function homePage(){
        return view('index');
    }

    public function aboutPage(){
        return view('about');
    }

    public function bookPage(){
        return view('book');
    }

    public function menuPage(){
        return view('menu');
    }

    public function allMenu(){
        return view('allMenu');
    }
}
