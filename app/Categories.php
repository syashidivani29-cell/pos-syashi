<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Products; //memanggil model yang berrelasi

class Categories extends Model
{
    protected $table= 'categories';
    protected $primaryKey ='categorie_id';
    protected $fillable =['name', 'description'];

    //relasi ke product
    public function products()
    {
        return $this->hasMany(products::class, 'categorie_id'); //hasmany untuk table master
    }
}
