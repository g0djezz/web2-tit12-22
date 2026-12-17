
@extends('layouts.app')

@section('title','เพิ่มสินค้า')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #090919, #151535, #211442);
        color: white;
    }

    h1 {
        text-align: center;
        color: #c4a5ff;
        text-shadow: 0 0 15px #8b5cf6;
        margin: 30px;
    }

    form {
        width: 450px;
        margin: 30px auto;
        padding: 30px;
        background: rgba(25, 25, 55, 0.95);
        border: 1px solid #805ad5;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.4);
    }

    label {
        display: inline-block;
        margin: 10px 0;
        color: #c4b5fd;
    }

    input {
        width: 100%;
        padding: 10px;
        box-sizing: border-box;
        background: #101025;
        color: white;
        border: 1px solid #554080;
        border-radius: 7px;
    }

    input:focus {
        outline: none;
        border-color: #a78bfa;
        box-shadow: 0 0 10px #8b5cf6;
    }

    button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        background: linear-gradient(90deg, #6d28d9, #9333ea);
        color: white;
        border: none;
        border-radius: 7px;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background: #a855f7;
        box-shadow: 0 0 15px #a855f7;
    }
</style>

<h1>สร้างสินค้าใหม่</h1>

<form action="{{ route('products.store') }}" method="post">
    @csrf
    <label for="">ชื่อสินค้า</label>
    <input type="text" name="name">

    <br>

    <label for="">ราคา</label>
    <input type="number" name="price" value="{{ old('price') }}" min="0" max="9999999999" step="1" required>
    @error('price')
        <p role="alert">{{ $message }}</p>
    @enderror

    <br>

    <label for="">รายละเอียด</label>
    <input type="text" name="desc">

    <br>

    <label for="">ภาพสินค้า</label>
    <input type="text" name="image">

    <br>

    <button type="submit">บันทึก</button>

</form>

@endsection
