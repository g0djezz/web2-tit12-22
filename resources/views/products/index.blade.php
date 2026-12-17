
@extends('layouts.app')

@section('title', 'รายการสินค้า')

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

    table {
        width: 90%;
        margin: auto;
        border-collapse: collapse;
        background: #191932;
        color: white;
        border: 1px solid #805ad5;
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.4);
    }

    th {
        background: #302052;
        color: #c4b5fd;
        padding: 15px;
        border: 1px solid #554080;
    }

    td {
        padding: 12px;
        text-align: center;
        border: 1px solid #40335e;
    }

    tr:hover {
        background: #292044;
    }

    img {
        border-radius: 8px;
        border: 2px solid #805ad5;
    }

    a {
        color: #c4a5ff;
        text-decoration: none;
        margin: 5px;
    }

    a:hover {
        color: #e9d5ff;
        text-shadow: 0 0 10px #a855f7;
    }
</style>

<h1>รายการสินค้า</h1>

<table border="1">
    <tr>
        <th>รหัสสินค้า</th>
        <th>ชื่อ</th>
        <th>ราคา</th>
        <th>รายละเอียด</th>
        <th>ภาพ</th>
        <th>จัดการ</th>
    </tr>
    @foreach ($products as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->price }}</td>
        <td>{{ $p->desc }}</td>
        <td>
            <img src="{{ $p->image }}" alt="" width="200">
        </td>
        <td>
            <a href="{{ route('products.edit', $p) }}">แก้ไข 📝</a>

            <a href="{{ route('products.delete', $p)}}">ลบ 🗑️</a>
        </td>
    </tr>
    @endforeach
</table>

@endsection
