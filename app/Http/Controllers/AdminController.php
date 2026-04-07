<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   public function index(){
        return view('admin.createBlog');
   }

   public function store(Request $request){

   $validated = $request->validate([
    "title" => "required|string|max:250",
    "description" => "required|string|max:1000"
   ]);

   Post::create($validated);

   return redirect("/posts");

   }
}
