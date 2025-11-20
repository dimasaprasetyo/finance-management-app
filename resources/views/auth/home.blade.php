@extends('layouts/blankLayout')

@section('title', 'Login')

@section('page-style')
@vite([
  'resources/assets/vendor/scss/pages/page-auth.scss'
])
<style>
  /* ===== Background dengan Gambar ===== */
  body {
    background: 
      /* linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.9)),  */
      url("{{ asset('assets/img/backgrounds/Background.jpg') }}") no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
  }

  /* ===== Card Login ===== */
  .card {
    animation: fadeInUp 0.7s ease-out;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    background-color: #ffffffcc;
    backdrop-filter: blur(12px);
    position: relative;
    z-index: 2;
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* ===== Logo ===== */
  .app-brand img {
    filter: drop-shadow(0 0 10px rgba(110, 90, 255, 0.3));
    transition: all 0.3s ease;
  }
  .app-brand img:hover {
    transform: scale(1.03);
  }

  /* ===== Tombol Login ===== */
  .btn-primary {
    transition: all 0.3s ease;
    background: linear-gradient(90deg, #2962ff, #9b7bff);
    border: none;
  }
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(123, 97, 255, 0.3);
  }

  /* ===== Text ===== */
  .auth-quote {
    font-style: italic;
    font-size: 0.95rem;
    color: #6b6b7a;
  }

  .auth-version {
    font-size: 0.8rem;
    color: #a0a0b2;
  }
</style>
@endsection

@section('content')
<div class="position-relative">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-6 mx-4">

      <!-- Login -->
      <div class="card p-7">
        <!-- Logo -->
        <div class="app-brand justify-content-center mt-5">
          <img src="{{ asset('assets/wangun-logo/wgn20-tr.png') }}" style="width: 50%; height: auto;">
        </div>
        <!-- /Logo -->

        <div class="card-body mt-1 text-center">
          <h4 class="mb-1 fw-bold">Welcome to Wangun Dev! 👋🏻</h4>
          <p class="mb-5 text-muted">Sign in and build the future</p>

          <form id="formAuthentication" class="mb-5" action="{{ route('do-login') }}" method="POST">
            @csrf
            <div class="form-floating form-floating-outline mb-4 text-start">
              <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" autofocus>
              <label for="email">Email</label>
            </div>
            <div class="mb-4 text-start">
              <div class="form-password-toggle">
                <div class="input-group input-group-merge">
                  <div class="form-floating form-floating-outline">
                    <input type="password" id="password" class="form-control" name="password"
                      placeholder="••••••••••••" aria-describedby="password" />
                    <label for="password">Password</label>
                  </div>
                  <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line ri-20px"></i></span>
                </div>
              </div>
            </div>

            <div class="mb-5">
              <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
            </div>
          </form>

          <p class="auth-quote mb-4">“Empowering innovation — one line of code at a time.”</p>
          <p class="auth-version mb-0">Wangun Technology © {{ date('Y') }} | v1.2.0</p>
        </div>
      </div>
      <!-- /Login -->
    </div>
  </div>
</div>
@endsection
