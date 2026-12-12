@extends('layouts.app')

@section('content')
    @foreach ($sections as $section)
        @include($section['view'], ['section' => $section])
    @endforeach
@endsection
