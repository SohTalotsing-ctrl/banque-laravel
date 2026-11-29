<!DOCTYPE html>
<html>
  <head>
    <title>Banking</title>	
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <script src='{{ asset('js/jquery-3.2.1.min.js') }}'></script>
    <script src='{{ asset('js/popper.min.js') }}'></script>
    <script src='{{ asset('js/bootstrap.min.js') }}'></script>
  </head>
  
  <body style="background: url('{{ asset('images/bg-login2.jpg') }}');background-size: 100%">
  <h1 class="alert alert-success rounded-0">MCB Bank<small class="float-right text-muted" style="font-size: 12pt;"><kbd>Presented by:Duclair SOH TALOTSING</kbd></small></h1>
  <br>
  <br>
  @if ($errors->any())
    <div class="alert alert-danger w-25 float-right" style="margin-right: 222px">
      {{ $errors->first() }}
    </div>
  @endif
  <div id="accordion" role="tablist" class="w-25 float-right shadowBlack" style="margin-right: 222px">
    <br><h4 class="text-center text-white">Select Your Session</h4>
    <div class="card rounded-0">
      <div class="card-header" role="tab" id="headingOne">
        <h5 class="mb-0">
          <a style="text-decoration: none;" data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
          <button class="btn btn-outline-success btn-block">User Login</button>
          </a>
        </h5>
      </div>

      <div id="collapseOne" class="collapse" role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
        <div class="card-body">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <input type="email"  name="email" class="form-control" required placeholder="Enter Email">
          <input type="password" name="password"  class="form-control" required placeholder="Enter Password">
          <button type="submit" class="btn btn-primary btn-block btn-sm my-1" name="userLogin">Enter </button>
        </form>
        </div>
      </div>
    </div>
    <div class="card rounded-0">
      <div class="card-header" role="tab" id="headingTwo">
        <h5 class="mb-0">
          <a class="collapsed btn btn-outline-success btn-block" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            Manager Login
          </a>
        </h5>
      </div>
      <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo" data-parent="#accordion">
        <div class="card-body">
          <form method="POST" action="{{ route('login') }}">
          @csrf
          <input type="email" value="admin@mcbbank.com" name="email" class="form-control" required placeholder="Enter Email">
          <input type="password" name="password" value="password" class="form-control" required placeholder="Enter Password">
          <button type="submit" class="btn btn-primary btn-block btn-sm my-1" name="managerLogin">Enter </button>
        </form>
        </div>
      </div>
    </div>
    <div class="card rounded-0">
      <div class="card-header" role="tab" id="headingThree">
        <h5 class="mb-0">
          <a class="collapsed btn btn-outline-success btn-block" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
          Cashier Login
          </a>
        </h5>
      </div>
      <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree" data-parent="#accordion">
        <div class="card-body">
          <form method="POST" action="{{ route('login') }}">
          @csrf
          <input type="email" value="cashier@mcbbank.com" name="email" class="form-control" required placeholder="Enter Email">
          <input type="password" name="password" value="password" class="form-control" required placeholder="Enter Password">
          <button type="submit"  class="btn btn-primary btn-block btn-sm my-1" name="cashierLogin">Enter </button>
        </form>
        </div>
      </div>
    </div>
  </div>
  </body>
</html>