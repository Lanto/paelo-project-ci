<?php

namespace App\Http\Controllers\Admin;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() {
            $categories = Category::all();
        return view('admin.dashboard',compact('categories'));
    }
    public function create() {
        return view('admin.register');
    }
    
}
