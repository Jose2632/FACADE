@extends('layouts.app')

@section('titulo', 'Explorar')

@section('contenido')
<x-listar-post :posts="$posts" />
@endsection
