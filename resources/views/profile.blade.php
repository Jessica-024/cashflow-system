<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<style>
table {
  margin-left: auto;
  margin-right: auto;
  /* Optional: define a width less than its container */
  width: 100%;
}
th, td {
  padding: 10px;
}
    </style>
</head>
<!DOCTYPE html>
<html>
<head>
  <title>Profile</title>
</head>

<body>

@include('header')

<h2>My Profile</h2>

<table border="1">
    <tr>
        <td>Name</td>
        <td>{{ $user->name }}</td>
    </tr>

    <tr>
        <td>Email</td>
        <td>{{ $user->email }}</td>
    </tr>

    <tr>
        <td>Budget limit ( set to receive notification)
            <br> Now set as = {{ $user->budget_limit }}
</td>
        <td><form method="POST" action="/profile">
    @csrf

    <input type="number" name="budget" step="0.01">


    <button type="submit">Set</button>
</form>
    </td>

    </tr>
</table>
<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>

<script>

    </script>
</body>
</html>
