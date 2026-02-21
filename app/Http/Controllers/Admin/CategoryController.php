<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Category;

use Illuminate\Support\Facades\Auth;


class CategoryController extends Controller
{

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public $viewPath = "admin.category.";



public function index()
{
    $query = Category::query();

    if (request()->filled('search')) {
        $query->where('category_name', 'LIKE', '%' . request()->search . '%');
    }

    $category = $query->get();

    if (request()->ajax()) {
        return view($this->viewPath . 'list', compact('category'));
    }

    return view($this->viewPath . 'index', compact('category'));
}



    public function addCategory(Request $request)
    {


        $request->validate([
            'category_name' => 'required|string',

        ]);


        Category::create([
            'category_name' => $request->category_name,


        ]);


        return response()->json([
            'status' => true,
            'msg' => "Category Succesfully added.."
        ]);
    }


    public function EditCategory($id)
    {

        $data = Category::find($id);
        return view($this->viewPath . 'edit', [
            'data' => $data
        ]);
    }


    public function updateCategoryData(Request $request, $id)
    {

        $request->validate([
            'category_name' => 'required',


        ]);


        $category = Category::findOrFail($id);

        // Update the address data
        $category->category_name = $request->input('category_name');

        $category->save();

        return response()->json([
            'status' => true,
            'msg' => "Category updated successfully!"
        ]);
    }

    public function DeleteCategory($id)
    {
        $category = Category::find($id);
        $category->delete();

        return response()->json([
            'status' => true,
            'msg' => 'Deleted! The category has been deleted success.'

        ]);
    }




    public function StatusUpdate($id, $status)
    {

        $data = Category::find($id);

        if (!$data) {
            return response()->json([
                'status' => false,
                'msg' => 'Category not found'
            ]);
        }


        $data->status = $status;
        $data->save();

        return response()->json([
            'status' => true,
            'msg' => 'Status updated successfully'
        ]);
    }
}
