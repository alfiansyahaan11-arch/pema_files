@extends('admin.layouts.master')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna')

@section('content')
    @include('admin.users._form', ['user' => null])
@endsection
