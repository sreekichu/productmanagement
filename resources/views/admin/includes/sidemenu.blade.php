<div style="position:absolute;background-color: rgb(217, 126, 14); margin-left:0px;width:161px; height:2248px;">
                <p  style="position:absolute;top:18px;"><i class="fa fa-qrcode"></i>Dashboard</p>
          <!-- dropdown 1 -->
            <div class="dropdown" style="position:absolute;top:84px;">
  <button class="btn btn-success  dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fa fa-home"></i>&nbsp Home
  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
 <li><a class="dropdown-item" href="layer1.php">layer1</a></li>
    <li><a class="dropdown-item" href="layer2.php">layer2</a></li>
    <!-- <li><hr class="dropdown-divider"></li> -->
    <li><a class="dropdown-item" href="layer3.php">layer3</a></li>
    <li><a class="dropdown-item" href="layer4.php">layer4</a></li>
    <li><a class="dropdown-item" href="layer5.php">layer5</a></li>
    <li><a class="dropdown-item" href="banner1.php">Banner</a></li>
    <li><a class="dropdown-item" href="carousel1.php">Carousel</a></li>
  </ul>
</div>
<!-- dropdown 2 -->
 <div class="dropdown" style="position:absolute;top:154px;">
  <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
   <i class="fa fa-handshake-o"></i>&nbsp Products         
  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
   <li><a class="dropdown-item active" href="{{route('products.index')}}">Products</a>
   
   
  </ul>
</div>
<!-- dropdown 3 -->
 <div class="dropdown" style="position:absolute;top:224px;">
  <button class="btn btn-success  dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fa fa-info"></i>&nbsp about
  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
    <li><a class="dropdown-item active" href="aboutlayer1.php">Aboutlayer1</a></li>
    <li><a class="dropdown-item" href="aboutlayer2.php">Aboutlayer2</a></li>
    <li><a class="dropdown-item" href="aboutlayer3.php">Aboutlayer3</a></li>
   <li><a class="dropdown-item" href="aboutlayer4.php">Aboutlayer4</a></li>
   <li><a class="dropdown-item" href="aboutbanner.php">AboutBanner</a></li>
  </ul>
</div>
<!-- dropdown 4-->
 <div class="dropdown" style="position:absolute;top:296px;">
  <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
  <i class="fa fa-navicon"></i>&nbsp more
  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
  <li><a class="dropdown-item active" href="clientquery.php">Client enquiry</a></li>
    <li><a class="dropdown-item" href="footer1.php">footer1</a></li>
    <li><a class="dropdown-item" href="footer2.php">footer2</a></li>
  </ul>
</div>
<!-- dropdown 5 -->
 <div class="dropdown" style="position:absolute;top:369px;">
  <button class="btn btn-success  dropdown-toggle"  type="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fa fa-picture-o"></i> &nbsp Gallery
  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
    <li><a class="dropdown-item active" href="gallery.php">gallery</a></li>

    
  </ul>

</div>
 <div class="dropdown" style="position:absolute;top:450px;">
  <button class="btn btn-success" style="color:white"><a style="color:white; text-decoration:none;" href="" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">LogOut</a></button>
  
</div>
<!-- <p style="position:absolute;top:458px;"><i class="fa fa-qrcode"></i><a href="logout.php" style="text-decoration:none;color:black;">Logout</a></p> -->
</div>
 <form action ="{{route('logout')}}" id='logoutform' method="post" style="display:none;">
@csrf
@method('DELETE')
</form>