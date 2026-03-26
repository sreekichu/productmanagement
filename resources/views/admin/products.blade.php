@extends('admin.layouts.layout')
@section('content')
@include('admin.includes.sidemenu')
<!-- <h1>Hello Products</h1> -->

<!-- {{$product}} -->

 <div style=" position:absolute;top:0px;background-color:grey; width:1190px; height:2248px;margin-left:161px;">

        <div class="container"
            style=" position:absolute;background-color:white; width:1118px; top:34px;height:2248px;margin-left:36px;">
            <div class="mt-3">
                @if(Session::has('success'))
                <span class="success-message">
                    {{@Session::get('success')}}
                </span>
                @endif
            </div>
            <div id="deletemessage">

</div>
  <!-- {{$product}} -->
            <a href="{{route('products.create')}}"><button class="btn btn-primary" style="position:absolute;margin-left:950px;top:24px;width:69px;">Add</button></a><br><br>
  <table>
    <thead>
        <tr>
            <th id ="d1">Serial No</th>
            <th id ="d1">Image</th>
            <th id="d2">Product Name</th>
            <th id ="d3">Product Brand</th>
             <th id ="d4">Actions</th>

</tr>
</thead>
<tbody>
    @foreach($product as $item)
        <tr>
            <td id="d1" >{{$loop->index+1}}</td>
            <td id="d1" ><img src="/storage/uploads/products/{{$item->image}}"></td>
             <!-- <td id ="d2">{{$item->full_name}}</td> -->
             <td id ="d2">{{$item->product_name}}</td>
              <td id ="d3">{{$item->product_brand}}</td>
               <td >
                <a href="{{route('products.edit',$item->id)}}"><button class="btn btn-success" >Edit</button></a>&nbsp&nbsp

              <a href="{{route('products.show',$item->id)}}"> <button class="btn btn-warning" >Show</button></a>&nbsp;&nbsp;

              <!-- <button class="btn btn-danger" onclick="productdelete({{$item->id}})">ProductsDelete</button> -->
               <form action="{{route('products.destroy',$item->id)}}" method="post">
                                                @csrf
                                                @method('delete')
                                                 <button class="btn btn-danger justify-content-center" style="position:absolute;margin-left:16px;" type="submit">Delete</button>
                </form>
            </td>
       </tr>

       @endforeach
       <tr>
        <!-- <td> {{$product->links()}}</td> -->
</tr>


</tbody>

</table>
</div>

</div>

@endsection
