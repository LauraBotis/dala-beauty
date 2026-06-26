@extends('layouts.app')

@section('content')
    
    @include('user.partials.carousel', ['slider' => $slider])
    @include('user.partials.featured_products')
    @include('user.partials.featured_brands')


@endsection