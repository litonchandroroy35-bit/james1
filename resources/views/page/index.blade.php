
@extends('layouts.master')
@section('content')

Hello{{ $name }}
<br>
Your email is: {{ $email }}
<br>
@foreach ($data as $item)

    <li>{{ $item }}</li>
@endforeach
@endsection