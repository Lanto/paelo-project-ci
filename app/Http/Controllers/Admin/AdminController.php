<?php

namespace App\Http\Controllers\Admin;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() {
        $categories = Category::orderBy('cat_num', 'asc') // Assurez-vous que vous utilisez 'asc' pour un tri croissant
        ->select('cat_num', 'new_name','image','id','code')
        ->get();
        return view('admin.dashboard',compact('categories'));
    }
    public function create() {
        return view('admin.register');
    }
    
}
