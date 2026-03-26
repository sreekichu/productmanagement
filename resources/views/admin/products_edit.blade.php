@extends('admin.layouts.layout')

@section('content')
@include('admin.includes.sidemenu')

<div class="main-content-wrapper" style="margin-left: 250px; background-color: #f4f7f6; min-height: 100vh; padding: 40px;">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="d-flex align-items-center mb-4">
                    <h2 class="fw-bold text-dark">Edit Product</h2>
                    <span class="badge bg-primary ms-3">ID: #{{$product->id}}</span>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-5">
                        <h5 class="card-title mb-4 fw-semibold text-secondary">Product Details</h5>
                        <hr class="mb-4 opacity-10">

                        <form action="{{route('products.update',$product->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-medium">Product Name</label>
                                    <input type="text" name="proname" class="form-control @error('proname') is-invalid @enderror" value="{{$product->product_name}}">
                                    @error('proname') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Brand</label>
                                    <input type="text" name="probrand" class="form-control @error('probrand') is-invalid @enderror" value="{{$product->product_brand}}">
                                    @error('probrand') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Price ($)</label>
                                    <input type="text" name="proprice" class="form-control @error('proprice') is-invalid @enderror" value="{{$productdetails ? $productdetails->price : ''}}">
                                    @error('proprice') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-medium">Color</label>
                                    <input type="text" name="procolor" class="form-control @error('procolor') is-invalid @enderror" value="{{$productdetails ? $productdetails->color : ''}}">
                                    @error('procolor') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-medium">Description</label>
                                    <textarea name="prodescription" rows="3" class="form-control @error('prodescription') is-invalid @enderror">{{$productdetails ? $productdetails->description : ''}}</textarea>
                                    @error('prodescription') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-medium">Product Image</label>
                                    <div class="input-group">
                                        <input type="file" name="proimage" class="form-control" id="proimage">
                                    </div>
                                    <small class="text-muted mt-1 d-block">Leave empty to keep the current image.</small>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm" style="border-radius: 8px;">
                                         Update Product
                                    </button>
                                    <a href="#" class="btn btn-light px-4 py-2 ms-2">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* Adding some subtle hover effects for the form */
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25 red; /* Optional: adjust focus glow color */
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1);
    }
    .card {
        transition: transform 0.2s ease-in-out;
    }
</style>
@endsection