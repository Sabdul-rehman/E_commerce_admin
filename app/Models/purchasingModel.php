<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchasingModel extends Model
{
    protected $table = 'purchasing';
    public $timestamps = false;
    // return $this->belongsTo(Product::class, 'item_name'); 

    // purchasingModel.php
    public function category()
    {
        return $this->belongsTo(MainCategory::class, 'category', 'id');
    }

    public function subCategory()
    {
        return $this->belongsTo(subCatModel::class, 'sub_cat', 'id');
    }

    public function item()
    {
        return $this->belongsTo(addProduct::class, 'item_name', 'id');
    }



}
