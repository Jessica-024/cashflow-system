<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
@vite(['resources/css/app.css'])
<meta charset="UTF-8">

<title>Transaction</title>
</head>

<body>
@include('header')

<h2>Add Transaction</h2>

<h2>Add Transaction</h2>

<!-- 1️⃣ MANUAL FORM -->
<form action="/trans" method="POST">
    @csrf

    <label>Type</label>
    <input type="text" name="type" required>

    <label>Amount</label>
    <input type="number" name="amount" required>

    <label>Description</label>
    <input type="text" name="description">

    <button type="submit">Add Transaction</button>
</form>


<hr>

<!-- 2️⃣ SCAN RECEIPT FORM -->
<form method="POST" action="/receipt/scan" enctype="multipart/form-data">
    @csrf

    <input type="file"
           name="receipt"
           accept="image/*"
           capture="environment"
           required>

    <button type="submit">📸 Scan Receipt</button>
</form>


</body>
</html>


