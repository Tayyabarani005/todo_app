<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('images/bg.png') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }

    .brown-box {
      border: 3px solid #a56b51;
      color: #5C4033;
    }

    .btn-brown {
      background-color: #5C4033;
      color: #fff;
      border: none;
    }

    .btn-brown:hover {
      background-color: #8B5E3C;
      color: #fff;
    }
  </style>
</head>

<body>
  <div class="d-flex justify-content-end align-items-center vh-100">
    <div class="brown-box shadow rounded bg-transparent p-3" style="width:500px; height:450px; margin-right:30px;">
      <div class="container">
        <h4 class="p-2 text-center">Login</h4>

        @if($errors->has('login_error'))
        <div class="alert alert-danger text-center">
          {{$errors->first('login_error')}}
        </div>
        @endif


        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"">
            <span class=" text-danger">
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            </span>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            <span class="text-danger">
              @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('password.request') }}" class="small">Forgot Password?</a>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-brown mt-3">Login</button>
          </div>

        </form>
        <p class="mt-3 text-center">
          Don't have an account? <a href="{{'/register'}}">Register here</a>
        </p>
      </div>
    </div>
  </div>
</body>

</html>