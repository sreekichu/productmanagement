

@extends('admin.layouts.layout')
@section('content')
@include('admin.includes.sidemenu')
     
<!-- dashboard -->

 <div style=" position:absolute;top:0px;background-color:grey; width:1190px; height:679px;margin-left:161px;">
        <div class="container"
            style=" position:absolute;background-color:white; width:1118px; top:34px;height:615px;margin-left:36px;">
    <h1>Welcome to dashboard!!!</h1>
    
    <form action ="{{route('logout')}}" id='logoutform' method="post" style="display:none;">
@csrf
@method('DELETE')
</form>
   

</div>
</div>
@endsection

