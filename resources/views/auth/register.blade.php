<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Form Animation</title>
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
}

body {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #0f123c;
}

.container {
    background-color: #13173C;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(255, 253, 253, 0.2);
    width: 600px;
    padding: 40px 35px;
    text-align: center;
}

h2 {
    margin-bottom: 10px;
    color: #fbf3f3;
    font-weight: 700;
}

p {
    color: #fffbfb;
    font-size: 14px;
    margin-bottom: 25px;
}

.form-group {
    text-align: left;
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 6px;
    color: #fcf7f7;
    font-size: 14px;
    font-weight: 600;
}

input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 14px;
    transition: 0.2s;
}

.btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    border: none;
    border-radius: 10px;
    color: #fff;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
}

/* Animation styles */
.form-box.Register .animation {
    transform: translateX(120%) scale(0.9);
    opacity: 0;
    filter: blur(10px);
    transition: transform 0.7s ease, opacity 0.7s ease, filter 0.7s ease;
}

.container.active .animation {
    transform: translateX(0) scale(1);
    opacity: 1;
    filter: blur(0);
    transition-delay: calc(0.1s * var(--li));
}
</style>
</head>
<body>

<div class="container form-box Register">

    <h2 class="animation" style="--li:1;">Register</h2>
    <p class="animation" style="--li:2;">Please Register to continue</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group animation" style="--li:3;">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Name">
        </div>

        <div class="form-group animation" style="--li:4;">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="example@mail.com">
        </div>

        <div class="form-group animation" style="--li:5;">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Password">
        </div>

        <div class="form-group animation" style="--li:6;">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required placeholder="Confirm Password">
        </div>

        <button type="submit" class="btn animation" style="--li:7;">Register</button>
    </form>

</div>

<script>
    // عند كل تحميل للصفحة، تضاف الحركة
    window.addEventListener('DOMContentLoaded', () => {
        const container = document.querySelector('.container');
        container.classList.remove('active'); // نزيل أي active قديمة
        void container.offsetWidth; // إعادة تفعيل الـ animation
        container.classList.add('active');  // إضافة active لإظهار الحركة
    });
</script>

</body>
</html>

