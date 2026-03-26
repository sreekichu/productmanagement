<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Product extends Model
{
  use HasFactory;
 
    protected $fillable = [
        'product_name',
        'product_brand',
        'image'
    ];

    public function productdetails()
    {
        return $this->hasMany(ProductDetail::class, 'product_id');
    }
  // public function getProductNameAttribute($value){
  //   return strtoupper($value);
  // }
  //   public function getProductBrandAttribute($value){
  //   return strtoupper($value);
  // }
  // public function setProductNameAttribute($value){
  //   return $this->attributes['product_name']=strtoupper($value);
  // }
  // public function setProductBrandAttribute($value){
  //   return $this->attributes['product_brand']=strtoupper($value);
  // }
  public function getFullNameAttribute(){
   return $this->attributes['product_name'].' '.$this->attributes['product_brand'];
  }
  
}
