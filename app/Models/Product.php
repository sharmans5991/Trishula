<?php

namespace App\Models;
//namespace App\Models\Product;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Contracts\Auth\Authenticatable;

use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Support\Facades\Storage;

class Product extends Model implements Authenticatable
{
    use HasFactory;
    use AuthenticatableTrait;

    protected $tableble = "category";
    protected $table = "products";


    protected $fillable = [
        'category_id',
        'vendor_id',
        'desc_text',
        'product_name',
        'discount_type',
        'price',
        'discount',
        'status',
        'updated_at',
        'created_at',
        
    ];


    protected $casts = [
    'image' => 'array',
];

    // Product.php
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id'); // 'category_id' is the foreign key in the products table
    }

    // public function images(){
    //     return $this->hasMany(ProductImage::class, 'product_id');
    // }

    // public function vendor()
    // {
    //     return $this->belongsTo(Vendor::class, 'vendor_id');
    // }

    public function getDiscountedPrice()
    {
        if ($this->discount_type === 1) {
            return $this->price - $this->discount;
        } elseif ($this->discount_type === 0) {
            if($this->discount==null){
                return $this->price;
            }
            else{ 
                return $this->price - ($this->price * $this->discount / 100);
            }
        } 
    }

    // public function products()
    // {
    //     return $this->belongsToMany(Product::class, 'vendor_product_table_name')
    //                 ->wherePivot('status', 1); // 'vendor_product_table_name' with your actual pivot table name
    // }

}
