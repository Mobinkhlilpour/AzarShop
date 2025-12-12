<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <style>
        @font-face {
            font-family: 'Vazir';
            font-style: normal;
            font-weight: normal;
            src: url("{{ public_path('fonts/Vazirmatn-Regular.ttf') }}") format('truetype');
        }

        body {
            font-family: 'Vazir', sans-serif;
            direction: rtl;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px;
        }

        th {
            background: #f5f5f5;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>گزارش کامل سفارش‌ها</h2>

<table>
    <thead>
    <tr>
        <th>#</th>
        <th>مشتری</th>
        <th>شماره تلفن</th>
        <th>مبلغ</th>
        <th>وضعیت</th>
        <th>تاریخ</th>
    </tr>
    </thead>

    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->phone_number}}</td>
            <td>{{ $order->user->name ?? 'مهمان' }}</td>
            <td>{{ number_format($order->price) }} تومان</td>
            <td>{{ $order->status }}</td>
            <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
