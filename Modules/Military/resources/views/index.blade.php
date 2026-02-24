@extends('military::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('military.name') !!}</p>
@endsection
