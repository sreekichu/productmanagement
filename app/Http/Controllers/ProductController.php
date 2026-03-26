<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ImageUpload;

    public function index()
    {
        // dd('product list');
        $product = Product::query()
            ->select('id', 'product_name', 'product_brand', 'image')
            ->latest()
            ->paginate();

        return view('admin.products', compact('product'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('admin.products_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd('hi');
        $validate = $request->validate([
            'proname'        => 'required',
            'probrand'       => 'required',
            'proprice'       => 'required',
            'procolor'       => 'required',
            'prodescription' => 'required',
            'proimage'       => 'required|image|mimes:jpg,jpeg,png',
        ],
            [
                'proname'        => 'product name required',
                'probrand'       => 'product brand required',
                'proprice'       => 'Product price required',
                'procolor'       => 'Product color required',
                'prodescription' => 'Product description required',
                'proimage'       => 'Product image required',
            ]);

        $newproductname = $this->ImageUpload($validate['proimage'], 'products', $validate['proname']);
        $product        = Product::create([

            'product_name'  => $validate['proname'],
            'product_brand' => $validate['probrand'],
            'image'         => $newproductname,

        ]);

        $product->productdetails()->create([
            'price'       => $validate['proprice'],
            'color'       => $validate['procolor'],
            'description' => $validate['prodescription'],
        ]);
        return redirect()->route('products.index')->with('product added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $productdetails = $product->productdetails->first();

        return view('admin.products_show', compact('product', 'productdetails'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $productdetails = $product->productdetails->first();
        return view('admin.products_edit', compact('product', 'productdetails'));
        // dd($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //   dd($request->all());
        $validate = $request->validate([
            'proname'        => 'required',
            'probrand'       => 'required',
            'proprice'       => 'required',
            'procolor'       => 'required',
            'prodescription' => 'required',
            'proimage'       => 'nullable|image|mimes:jpg,jpeg,png',

        ], [
            'proname'        => 'Product name required',
            'probrand'       => 'Product brand required',
            'proprice'       => 'Product price required',
            'procolor'       => 'Product color required',
            'prodescription' => 'Product description required',
            'proimage'       => 'Product image required',

        ]);
        $product = Product::findOrFail($id);

        if ($request->hasFile('proimage')) {
            $oldimage = $product->image;

            if ($oldimage) {
                $image_path = public_path('storage/uploads/products' . $oldimage);

                if (file_exists($image_path)) {
                    unlink($image_path);
                }

            }
            $newproductname = $this->ImageUpload($validate['proimage'], 'products', $validate['proname']);
            $product->update([
                'image' => $newproductname,
            ]);
        }

        $product->product_name  = $validate['proname'];
        $product->product_brand = $validate['probrand'];

        $product->save();
        $product->productdetails()->updateOrCreate([
            'product_id' => $id,
        ],
            [

                'price'       => $validate['proprice'],
                'color'       => $validate['procolor'],
                'description' => $validate['prodescription'],
            ]);

        return redirect()->route('products.index')->with('success', 'Product Updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {

        $product->delete();
        return redirect()->route('products.index')->with('success',' product deleted succcessfully');
    }
}
