<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style>
/* From Uiverse.io by LightAndy1 */
.group {
  display: flex;
  line-height: 28px;
  align-items: center;
  position: relative;
  max-width: 190px;
}

#myInput {
  font-family: "Montserrat", sans-serif;
  width: 100%;
  height: 45px;
  padding-left: 2.5rem;
  box-shadow: 0 0 0 1.5px #2b2c37, 0 0 25px -17px #000;
  border: 0;
  border-radius: 12px;
  background-color: #16171d;
  outline: none;
  color: #bdbecb;
  transition: all 0.25s cubic-bezier(0.19, 1, 0.22, 1);
  cursor: text;
  z-index: 0;
}

#myInput::placeholder {
  color: #bdbecb;
}

#myInput:hover {
  box-shadow: 0 0 0 2.5px #2f303d, 0px 0px 25px -15px #000;
}

#myInput:active {
  transform: scale(0.95);
}

#myInput:focus {
  box-shadow: 0 0 0 2.5px #2f303d;
}



.filter-bar {
  display: flex;
  gap: 10px;            /* spacing between items */
  align-items: center;  /* vertical align */
  margin: 20px;
}



.date-form {
  display: flex;
  height:50px;
  gap: 5px;
}

.search-icon {
  position: absolute;
  left: 1rem;
  fill: #bdbecb;
  width: 1rem;
  height: 1rem;
  pointer-events: none;
  z-index: 1;
}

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
<body>

@include('header')

<div class="filter-bar">

    <!-- 🔍 Search -->
    <input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search..." />
<a href="{{ url('pdf/report') . '?' . http_build_query(request()->all()) }}"
   class="btn btn-primary">
   Download PDF
</a>    <!-- 📆 Filter by DAY -->
    <form method="GET" action="/viewtrans">
        <input type="date" name="date">
        <button type="submit">Day</button>
    </form>

    <!-- 📅 Filter by MONTH -->
    <form method="GET" action="/viewtrans">
        <input type="month" name="month">
        <button type="submit">Month</button>
    </form>

</div>

</div>

<table border="1">
    <table id="myTable" >

    <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Amount</th>
        <th>Description</th>
        <th>created at</th>

    </tr>

@foreach($trans ?? [] as $t)
    <tr>
        <td>{{ $t->id }}</td>
        <td>{{ $t->type }}</td>
        <td>{{ $t->amount }}</td>
        <td>{{ $t->description }}</td>
        <td>{{ $t->created_at }}</td>

        <td>
    <a href="/edit/{{ $t->id }}">Edit</a>
</td>
    </tr>
        <tr>

    @endforeach

            <td> TOTAL EXPENSE </td>
        <td></td>
        <td>{{ $total }}</td>
        </tr>
        <script>

/* function myFunction() {
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");

  for (i = 1; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[0];

    if (td) {
      txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }
  }*/

let text1 = "Good";
let text2 = "Morning";
let text3 = text1 + " " + text2;


 function myFunction() {
  var input, filter, table, tr, td, i, j, txtValue;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");

  for (i = 1; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td");
    let found = false;

    for (j = 0; j < td.length; j++) {
      if (td[j]) {
        txtValue = td[j].textContent || td[j].innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          found = true;
          break;
        }
      }
    }

    tr[i].style.display = found ? "" : "none";
  }
}
</script>
    </body>
