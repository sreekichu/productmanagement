<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

    <title>KichuLaravel</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        #t{
           background-color:white;
        }
        #p{
             background-color:white;
        }
   #d1{
        position:absolute;
        background-color:violet;left:66px;
        width:287px;height:280px;top:12px;
        border-radius:10px;
        border:black 3px solid;
        box-shadow:2px 2px  65px rgb(14, 25, 232) ;
        transition:1s ease-in-out;
        /* padding:23px; */
      }
      /* #d1:hover{
        transform:scale(1.5);
      } */
       #b1{
position:absolute;box-shadow: 2px 2px 15px rgb(30, 213, 20);border-radius:10px; top:223px;margin-left:98px;border:black 3px solid;
       }
      #b1:hover{
        background-color:green;
         transform:scale(0.9);
         opacity:transparent;
         box-shadow: 2px 2px 15px rgb(14, 25, 232)  ;
      }
      </style>
</head>
<body>
<section class="vh-100" style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Register Users</p>
               @if(Session::has('success'))
                  <div class="success">
{{
   \Session::get('success')
}}

    </div>
               @endif
                <form class="mx-1 mx-md-4" action="{{ route('storeuserdetails')}}" method="POST">
                @csrf

                @error('name')
                    <div class="error">
                      {{$message}}
                    </div><br/>
                    @enderror
                    @error('email')
                    <div class="error">
                      {{$message}}
                    </div><br/>
                    @enderror
                    @error('password')
                    <div class="error">
                      {{$message}}
                    </div><br/>
                    @enderror
                    @error('phone')
                    <div class="error">
                      {{$message}}
                    </div><br/>
                    @enderror
                  <div class="d-flex flex-row align-items-center mb-4">

              <!-- <i class="fa-solid fa-person"></i> -->
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <label class="form-label" for="form3Example1c"> Name</label>
                      <input type="text" id="form3Example1c" name="name" class="form-control" />
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <!-- <i class="fas fa-envelope fa-lg me-3 fa-fw"></i> -->
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <label class="form-label" for="form3Example3c"> Email</label>
                      <input type="email" id="form3Example3c" name="email" class="form-control"  />
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <!-- <i class="fas fa-lock fa-lg me-3 fa-fw"></i> -->
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                              <label class="form-label" for="form3Example4c">Password</label>
                      <input type="password" id="form3Example4c" name="password" class="form-control" />
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <!-- <i class="fas fa-key fa-lg me-3 fa-fw"></i> -->
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <label class="form-label" for="form3Example4cd">Phone Number</label>
                      <input type="text" id="form3Example4cd" name="phone" class="form-control" />
                    </div>
                  </div>

                  <!-- <div class="form-check d-flex justify-content-center mb-5">
                    <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3c" />
                    <label class="form-check-label" for="form2Example3">
                      I agree all statements in <a href="#!">Terms of service</a>
                    </label>
                  </div> -->

                  <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                    <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg">Register</button>&nbsp
                  </div>
                
                   
                </form>

              </div>
              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">

                <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-registration/draw1.webp"
                  class="img-fluid" alt="Sample image">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>
