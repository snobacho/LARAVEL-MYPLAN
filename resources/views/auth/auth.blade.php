<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <title>Auth Toggle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            width: 400px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
        }
        .tabs button {
            flex: 1;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            background: #f7f7f7;
            transition: background .3s;
        }
        .tabs button.active {
            background: #fff;
            border-bottom: 3px solid #ff9900;
        }
        .form {
            display: none;
            padding: 20px;
        }
        .form.active {
            display: block;
        }
        .form input {
            width: 100%;
            margin: 8px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .form button {
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            background: #ff9900;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .form button:hover {
            background: #e68a00;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="tabs">
        <button class="tab-btn active" data-target="register">რეგისტრაცია</button>
        <button class="tab-btn" data-target="login">შესვლა</button>
    </div>

    <!-- Register -->
    <div class="form active" id="register">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="text" name="name" placeholder="სახელი" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="ტელეფონის ნომერი" required>
            <input type="password" name="password" placeholder="პაროლი" required>
            <input type="password" name="password_confirmation" placeholder="გაიმეორე პაროლი" required>
            <button type="submit">რეგისტრაცია</button>
        </form>
    </div>

    <!-- Login -->
    <div class="form" id="login">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" placeholder="ელ-ფოსტა" required>
            <input type="password" name="password" placeholder="პაროლი" required>
            <button type="submit">შესვლა</button>
        </form>
    </div>
</div>

<script>
    const buttons = document.querySelectorAll('.tab-btn');
    const forms = document.querySelectorAll('.form');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            forms.forEach(f => f.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.target).classList.add('active');
        });
    });
</script>
</body>
</html>
