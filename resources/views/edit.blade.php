<!DOCTYPE html>
<html>
    @vite(['resources/css/app.css'])
@include('header')
    <title>Edit Transaction</title>
</head>
<body>

<h2>Edit Transaction</h2>

<form action="/update/{{ $trans->id }}" method="POST">
    @csrf

    <label>Type</label>
    <input type="text" name="type" value="{{ $trans->type }}">

    <label>Amount</label>
    <input type="number" name="amount" value="{{ $trans->amount }}">

    <label>Description</label>
    <input type="text" name="description" value="{{ $trans->description }}">

    <button type="submit">Update</button>
</form>
<form action="/delete/{{ $trans->id }}" method="POST">
    @csrf

    <button type="submit" onclick="return confirm('Are you sure to delete?')">
            Delete </button>

</body>
</html>
