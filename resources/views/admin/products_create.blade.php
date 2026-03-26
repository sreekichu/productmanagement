@extends('admin.layouts.layout')

@section('content')
@include('admin.includes.sidemenu')

<div class="main-content-wrapper" style="margin-left: 250px; background-color: #f8f9fa; min-height: 100vh; padding: 40px;">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-7">
                
                <div class="mb-4 text-center">
                    <h2 class="fw-bold text-dark mb-1">Add New Product</h2>
                    <p class="text-muted">Fill in the details below to list a new item in your inventory.</p>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{route('products.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Product Name</label>
                                    <input type="text" name="proname" class="form-control form-control-lg @error('proname') is-invalid @enderror" placeholder="e.g. Dell Latitude 5420" value="{{ old('proname') }}">
                                    @error('proname') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Brand</label>
                                    <input type="text" name="probrand" class="form-control @error('probrand') is-invalid @enderror" placeholder="e.g. Dell" value="{{ old('probrand') }}">
                                    @error('probrand') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="proprice" class="form-control @error('proprice') is-invalid @enderror" placeholder="0.00" value="{{ old('proprice') }}">
                                    </div>
                                    @error('proprice') <div class="invalid-feedback d-block">{{$message}}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Color</label>
                                    <input type="text" name="procolor" class="form-control @error('procolor') is-invalid @enderror" placeholder="e.g. Space Grey" value="{{ old('procolor') }}">
                                    @error('procolor') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea name="prodescription" rows="4" class="form-control @error('prodescription') is-invalid @enderror" placeholder="Describe the product features...">{{ old('prodescription') }}</textarea>
                                    @error('prodescription') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Product Image</label>
                                    <div class="p-3 border-dashed rounded text-center bg-light" style="border: 2px dashed #dee2e6;">
                                        <input type="file" name="proimage" class="form-control" id="proimage">
                                        <small class="text-muted mt-2 d-block">Recommended size: 800x800px (JPG, PNG)</small>
                                    </div>
                                      @error('proimage') <div class="invalid-feedback">{{$message}}</div> @enderror
                                </div>
                                

                                <div class="col-12 pt-3">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4 me-md-2">Discard</a>
                                        <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">
                                             Create Product
                                        </button>
                                    </div>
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
    /* Styling to make the inputs feel more "App-like" */
    .form-control {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        padding: 0.6rem 1rem;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    }
    .btn-primary {
        border-radius: 10px;
        padding: 10px 25px;
        background: linear-gradient(45deg, #0d6efd, #0056b3);
        border: none;
    }
    .btn-outline-secondary {
        border-radius: 10px;
    }
</style>
@endsection