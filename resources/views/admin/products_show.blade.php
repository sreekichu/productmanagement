@extends('admin.layouts.layout')
@section('content')
@include('admin.includes.sidemenu')
<div style=" position:absolute;top:0px;background-color:grey; width:1190px; height:2248px;margin-left:161px;">
        <div class="container"
            style=" position:absolute;background-color:white; width:1118px; top:34px;height:2248px;margin-left:36px;">
 <h1 style="margin-left:56px;"><u> Products</u></h1> <br>,.
 <div class="card p-2 ms-5" style="position:absolute;width: 21rem;border-style:solid; border-color:black;">
  <!-- <img src="..." class="card-img-top" alt="..."> -->
   <!-- {{$productdetails ? $productdetails->description : ''}} -->
   <form action="" method="post">
    @csrf
    
  <div class=" card-body p-2"  style="border-radius:10px;   font-weight:600;  font-size: 13pt; ">
   
    <label  class="mt-2 ms-0 " for=""><b style="color:red;">Product name:&nbsp;&nbsp;<span style="color:black;">{{ucwords($product->product_name)}}</span></b></label><br><br>
 
  <label  class="mt-2 ms-0" for=""><b style="color:green;">Product brand:&nbsp;&nbsp;<span style="color:black;">{{ucwords($product->product_brand)}}</span></b></label><br><br>
   <label  class="mt-2 ms-0 " for=""><b style="color:red;">Product price:&nbsp;&nbsp;<span style="color:black;">{{$productdetails ? $productdetails->price : ''}}</span></b></label><br><br>
 
  <label  class="mt-2 ms-0" for=""><b style="color:green;">Product color:&nbsp;&nbsp;<span style="color:black;">{{$productdetails ? $productdetails->color : ''}}</span></b></label><br><br>
       <label  class="mt-2 ms-0 " for=""><b style="color:red;">Product description:&nbsp;&nbsp;<span style="color:black;">{{$productdetails ? $productdetails->description : ''}}</span></b></label><br><br>
 
  
    
   <a class="btn btn-primary" href="{{route('products.index')}}" >back</a>
  </div>
</div>
</div>
</div>
@endsection