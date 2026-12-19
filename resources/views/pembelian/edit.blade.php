@extends('layouts.pembelian')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-5">
        Edit Pembelian
    </h1>

    <form action="{{ route('pembelian.update', $pembelian->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('pembelian.form')

    </form>

</div>

@endsection