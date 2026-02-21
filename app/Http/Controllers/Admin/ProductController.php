<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image as Image;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public $viewPath = "admin.product.";




    public function index()
    {

        $category = Category::get();

        $query = Product::orderBy('created_at');

        if (!empty(request()->query('search'))) {
            $query->where('product_name', 'LIKE', '%' . request()->query('search') . '%')
                ->orWhere('price', 'LIKE', '%' . request()->query('search') . '%')
                ->orWhere('discount', 'LIKE', '%' . request()->query('search') . '%');
        }

        $products = $query->get();

        if (request()->ajax()) {
            return view($this->viewPath . 'list', [
                'products' => $products,
                'categories' => $category
            ]);
        }

        return view($this->viewPath . 'index', [
            'products' => $products,
            'categories' => $category
        ]);
    }


    public function addProduct(Request $request)
    {
        $request->validate([
            'product_name' => 'required',
            // 'discount_type' => 'required|numeric',
            'price' => 'required|numeric',
            'category' => 'required',
            'photos' => 'required'
        ]);

        $product = Product::create([
            'category_id' => $request->category,
            'product_name' => $request->product_name,
            'discount_type' => $request->discount_type,
            'price' => $request->price,
            'discount' => $request->discount,
            'desc_text' => $request->desc_text,


        ]);

           $images = [];

    foreach ($request->file('photos') as $index => $img) {
        $name = time() . "_$index." . $img->getClientOriginalExtension();
        $img->move(storage_path('product_images'), $name);
        $images[] = $name;
    }

    $product->image = $images;
    $product->save();

        return response()->json([
            'status' => true,
            'msg' => "Product Succesfully added.."
        ]);
    }


    public function EditProduct($id)
    {
        $categories = Category::get();
        $data = Product::find($id);
        return view($this->viewPath . 'edit', [
            'data' => $data,
            'categories' => $categories,
        ]);
    }


    public function updateProductData(Request $request, $id)
    {
        $request->validate([
            'product_name' => [
                'required',
                // Rule::unique('product_name')
            ],
            'discount_type' => 'required',
            'price' => 'required|numeric',
            'discount' => 'required|numeric',   //required if discount_type select
            'category' => 'required'
        ]);


        $products = Product::findOrFail($id);
        $products->product_name = $request->product_name;
        $products->discount_type = $request->discount_type;
        $products->price = $request->price;
        $products->discount = $request->discount;
        $products->category_id = $request->category;
        $products->desc_text = $request->desc_text;

        /* ===== IMAGE UPDATE ===== */
            if ($request->hasFile('photos')) {

        // delete old images
        if (!empty($products->image)) {
            foreach ($products->image as $old) {
                $path = storage_path('product_images/' . $old);
                if (file_exists($path)) unlink($path);
            }
        }

        // upload new images
        $newImages = [];
        foreach ($request->file('photos') as $index => $img) {
            $name = time() . "_$index." . $img->getClientOriginalExtension();
            $img->move(storage_path('product_images'), $name);
            $newImages[] = $name;
        }

        $products->image = $newImages;
        $products->save();
    }
            $products->save();

        return response()->json([
            'status' => true,
            'msg' => "Products updated successfully!"
        ]);
    }

    public function DeleteProduct($id)
    {
        $products = Product::find($id);
        $products->delete();

        return response()->json([
            'status' => true,
            'msg' => 'Deleted! The poduct has been deleted success.'

        ]);
    }

    public function StatusUpdate($id, $status)
    {

        $data = Product::find($id);

        if (!$data) {
            return response()->json([
                'status' => false,
                'msg' => 'Product not found'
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
