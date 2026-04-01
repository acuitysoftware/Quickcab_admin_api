<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Validator;
use Session;
use Str;
class CategoryController extends Controller
{
    public function index()
    {
        $data['title'] = "Category List";
        $data['categories'] = Category::paginate(20);
        
        return view('admin.category.index', $data);
    }
    public function create()
    {
        $data['title'] = "Category Add";
        $data['action'] = route('categories.store');
        $data['method'] = "post";
        $data['category'] = new Category;
        
        return view('admin.category.create-edit', $data);
    }
    public function edit($id)
    {
        $data['category'] = Category::find($id);
        $data['title'] = "Category Edit";
        return view('admin.category.create-edit', $data);
    }

    public function store(Request $request)
    {
        dd($request->all());
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories',
            'active' => 'required|integer',
            'image' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '0',
                'errors' => $validator->errors()
            ]);
        }

        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();       
            $request->image->storeAs('public/category_images',$image);
            $fileName = 'category_images/'.$image;
            
        }
        else{

            $fileName = null;
        } 

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'active' => $request->active,
            'image' => $fileName,
        ]);
        return response()->json([
            'status' => '1',
            'message' => "Category added successfully"
        ]);
    }
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name,'.$category->id,
            'active' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '0',
                'errors' => $validator->errors()
            ]);
        }
        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();       
            $request->image->storeAs('public/category_images',$image);
            $fileName = 'category_images/'.$image;
            if(isset($category->image))
            {
                @unlink(storage_path('app/public/' .$category->image));
            }
        }
        else{

            $fileName = $category->image;
        } 

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'active' => $request->active,
            'image' => $fileName,
        ]);
        return response()->json([
            'status' => '1',
            'message' => "Category update successfully"
        ]);
    }
    
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => '0',
                'errors' => $validator->errors()
            ]);
        }
        $category = Category::find($request->id);
        if($category){
           
            if(isset($category->image))
            {
                @unlink(storage_path('app/public/' .$category->image));
            }
            $category->delete();
            Session::flash('success','Category delete successfully');
            return response()->json([
                'status' => '1',
                'message' => "Category delete successfully"
            ]);
        }
        else{
            Session::flash('error','Delete not allowed');
            return response()->json([
                'status' => '0',
                'message' => "Delete not allowed"
            ]);
        } 

       
    }
}
