
@extends('welcome')
@section('content')

@include('content.left')
@yield('middle')
@include('content.right')
@endsection
