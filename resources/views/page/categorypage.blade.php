
@extends('layouts.master')
@section('content')

    Hello{{ $name }}
    <br>
    Your nick name: {{ $nick_name }}
    <br>
    Your email is: {{ $email }}
    <br>
    @foreach ($data as $nick_name)

    <li>{{ $nick_name }}</li>
@endforeach
@endsection
