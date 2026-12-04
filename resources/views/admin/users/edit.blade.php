@extends('admin.layouts.master')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')

@section('content')
    @include('admin.users._form', ['user' => $user])
@endsection
