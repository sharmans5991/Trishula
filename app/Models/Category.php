<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use App\Models\Product;



class Category extends Model implements Authenticatable

{
    use HasFactory;
    use AuthenticatableTrait;

 /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = "category";
    protected $fillable = [
        'vendor_id',
        'category_name',
        'status',
        'created_at',
        'updated_at'
        
    ];
    

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    // public function products()
    // {
    //     return $this->hasMany(Product::class, 'category_id')->where('status', 1);
    // }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

}
