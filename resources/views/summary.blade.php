<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>
<style>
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

<h2>Cashflow Summary</h2>

<!-- Month Filter -->
<form method="GET">
    <input type="month" name="month" value="{{ $monthInput }}">
    <button type="submit">Filter</button>
</form>

<div style="background:#eee; width:300px;">
  </div>
</div>

<div id="myPlot" style="
  place-items: center;  display: centre;">

</div>
@if($exceeded)
    <div style="color:red; font-weight:bold;">
        ⚠️ You have exceeded your monthly budget! in {{ $monthInput}}
    </div>
@else
    <div style="color:black; font-weight:bold;">
        ✔ You are still within your monthly budget! in {{ $monthInput}}
    </div>
@endif
<div>
    <h3>Insights</h3>

    @foreach($insights as $i)
        <p>{{ $i }}</p>
    @endforeach
</div>
<h4 style="text-align:center;" >
   <p> Total CashFlow in {{ $monthInput}} : {{ $total }}</p>
</h4>


<!--<p>Exceeded: {{ $exceeded ? 'YES' : 'NO' }}</p>
-->




<script>
const xArray = @json($types);
const yArray = @json($amounts);

const layout = {
    title: "Cashflow Summary ({{ $monthInput }})"
};

const data = [{
    labels: xArray,
    values: yArray,
    hole: 0.4,
    type: "pie"
}];

Plotly.newPlot("myPlot", data, layout);



</script>

</body>
</html>
