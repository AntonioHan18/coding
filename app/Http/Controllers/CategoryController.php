<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{

    public function create()
     {
        return view('category.create');
     }

     public function store(Request $request)
      {
        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;
        return $category->save();
     }

     public function index()
     {
        $categories = Category::all();
        // return $categories;
        return view('category.index',compact('categories'));
     }

       public function destroy($id)
     {
        // return $id;
        $category = Category::find($id);
        $category->delete();
        return redirect()->route('category.index');

     }
     public function edit($id)
     {
        // return $id;
        $category = Category::find($id);
        return view('category.edit',compact('category'));

     }
     public function update(Request $request,$id)
     {
        $category = Category::find($id);
        // return $category;
        $category->name = $request->name;
        $category->description = $request->description;
        $category->update();
         return redirect()->route('category.index');
     }

}
