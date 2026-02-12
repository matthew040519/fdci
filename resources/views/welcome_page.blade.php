@extends('app.layout')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="text-center text-white">
        <h1 class="display-4 mb-4">Welcome</h1>
        <p class="lead mb-5">Get started with our application</p>
        <a href="{{ route('users.contacts') }}" class="btn btn-light btn-lg">
            Continue
        </a>
    </div>
</div>
@endsection