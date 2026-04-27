<form method="POST" action="/receipt/scan" enctype="multipart/form-data">
    @csrf

    <input type="file" name="receipt" accept="image/*" capture="environment">

    <button type="submit">Scan Receipt</button>
</form>
