<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;
    protected $table = 'product_images'; // Ensure the correct table name here


    protected $fillable = [
        'product_id',
        'image_name',
        'updated_at',
        'created_at',
    ];

    protected $appends = [
        'product_images_url'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    //get company logo
    public function getProductImagesUrlAttribute(){
        if($this->image_name AND Storage::disk('public')->exists('product_images/'.$this->image_name)){
            return url('storage/app/public/product_images/'.$this->image_name);
        }
        return asset('assets/img/no-photo.jpg');
    }


}
