@extends('layouts.site')
@section('content')
    <div class="breadcrumb-section">
        <div class="container">
            <h2>Forgot password</h2>
            <nav class="theme-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="index.html">Home</a>
                    </li>
                    <li class="breadcrumb-item active">Forgot password</li>
                </ol>
            </nav>
        </div>
    </div>
    <section class="pwd-page section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 m-auto">
                    <h2>Forget Your Password</h2>

                    <!-- عرض رسالة الحالة بعد إرسال البريد -->
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="theme-form">
                        @csrf
                        <div class="form-row row">
                            <div class="col-md-12">
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Enter Your Email" required>
                                @error('email')
                                    <span class="text-danger mt-2 d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-12 mt-3">
                                <button type="submit" class="btn btn-solid w-auto">Submit</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection