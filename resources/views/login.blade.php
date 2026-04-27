<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @vite(['resources/css/app.css'])
    <meta charset="UTF-8">
    <title>CashFlow</title>

    <style>
        /* ===== HERO ===== */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
        }

        .subhead {
            color: #555;
            margin-bottom: 10px;
        }

        .subhead-small {
            font-size: 13px;
            color: gray;
        }

        .btn {
            padding: 10px 20px;
            background: dodgerblue;
            color: white;
            border: none;
            cursor: pointer;
            display: inline-block;
            margin: 10px;
        }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 20px;
            width: 300px;
            border-radius: 10px;
        }

        .close {
            float: right;
            cursor: pointer;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
    </style>
</head>

<body>

@include('header')

<!-- ================= HERO ================= -->
<h1>Take control of your cash flow</h1>

<Get class="subhead">
Track, manage, and understand your finances in one simple dashboard.
<br>
<br>
Get Started</p>

<p class="subhead-small">
Sign in or register to begin your financial journey.
</p>

<!-- ================= BUTTONS ================= -->
<button class="btn" onclick="openModal('registerModal')">Register</button>
<button class="btn" onclick="openModal('loginModal')">Login</button>

<!-- ================= REGISTER MODAL ================= -->
<div id="registerModal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal('registerModal')">&times;</span>

        <h3>Register</h3>

        <form name="registerForm" action="/register" method="POST" onsubmit="return checkRegister()">
            @csrf

            <input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" required>            <input type="password" name="password" placeholder="Password" minlength="8" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button class="btn" type="submit">Register</button>
        </form>

    </div>
</div>

<!-- ================= LOGIN MODAL ================= -->
<div id="loginModal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal('loginModal')">&times;</span>

        <h3>Login</h3>

        <form action="/login" method="POST">
            @csrf

            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="psw" placeholder="Password" required>

            <button class="btn" type="submit">Login</button>
        </form>

    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
function openModal(id) {
    document.getElementById(id).style.display = "block";
}

function closeModal(id) {
    document.getElementById(id).style.display = "none";
}


window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}

function checkRegister() {
    let password = document.forms["registerForm"]["password"].value;
    let confirm = document.forms["registerForm"]["confirm_password"].value;


    // 2. check password match
    if (password !== confirm) {
        alert("Password not same!");
        return false;
    }

    return true; // OK submit
}



</script>

</body>
</html>
