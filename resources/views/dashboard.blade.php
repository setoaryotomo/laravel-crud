@extends('layouts.app')
@section('content')
    <h1 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}!</h1>
    <p>Role kamu: {{ auth()->user()->role }}</p>
@endsection