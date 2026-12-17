
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #090919, #151535, #211442);
            color: white;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        div:first-child {
            background: rgba(15, 15, 40, 0.95);
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #805ad5;
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.4);
        }

        a {
            color: #c4a5ff;
            text-decoration: none;
            margin: 0 15px;
            padding: 10px 20px;
            border: 1px solid #805ad5;
            border-radius: 8px;
            transition: 0.3s;
        }

        a:hover {
            background: #6d28d9;
            color: white;
            box-shadow: 0 0 15px #a855f7;
        }

    </style>
</head>
<body>

    <div>
        <a href="{{ route('products.index')}}">หน้าแรก</a>
        <a href="{{ route('products.create')}}">เพิ่มสินค้า</a>
    </div>

    @yield('content')

</body>
</html>
