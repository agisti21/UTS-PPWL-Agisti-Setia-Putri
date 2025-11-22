@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row mb-4">
        <div class="col-lg-16 col-md-12 mb-4">
            <div class="card h-100">
                <div class="row g-0">
                    <div class="col-md-7 p-4">
                        <h5 class="card-title mb-3">Selamat datang di Dashboard UTS PPWL!</h5>
                        <p class="mb-0">
                            Selamat Datang, <strong>{{ Auth::user()->name }}</strong>
                            <br>
                        </p>
                    </div>
                    <div class="col-md-5 text-center p-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/921/921071.png"
                             alt="Dashboard Illustration"
                             width="150">
                    </div>
                </div>
            </div>
        </div>

    

    </div>

    <!-- Card total produk -->
   

</div>
@endsection
