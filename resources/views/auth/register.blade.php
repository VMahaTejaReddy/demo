You said:
@extends("layouts.default")
@section("title", "Sign Up")
@section("content")
<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    {{-- Success & Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success w-100 text-center">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger w-100 text-center">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 420px;">
        <div class="card-header bg-info text-white text-center fs-4 fw-bold rounded-top-4">
            Create Account
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                @csrf

                {{-- Username --}}
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold text-info-emphasis">Username</label>
                    <input 
                        type="text" 
                        class="form-control border-info-subtle" 
                        id="username" 
                        name="username"
                        value="{{ old('username') }}" 
                        placeholder="Enter your username" 
                        required
                    >
                    @error('username')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-info-emphasis">Email address</label>
                    <input 
                        type="email" 
                        class="form-control border-info-subtle" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        placeholder="Enter your email" 
                        required
                    >
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-info-emphasis">Password</label>
                    <input 
                        type="password" 
                        class="form-control border-info-subtle" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password" 
                        required
                    >
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold text-info-emphasis">Confirm Password</label>
                    <input 
                        type="password" 
                        class="form-control border-info-subtle" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        placeholder="Re-enter your password" 
                        required
                    >
                    @error('password_confirmation')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-info text-white w-100 fw-semibold" id="register_button">Register</button>
            </form>
        </div>
        <div class="text-center py-3 bg-light rounded-bottom-4">
            <a href="{{ route('login') }}" class="text-decoration-none text-info">Already have an account? Login</a>
        </div>
    </div>
</div>
@endsection

<script>
    document.getElementById('register_button').addEventListener('click', function(event){
        event.preventDefault();
    });
    const username = $('#username').val();
    const email = $('#email').val();
    const password = $('#password').val();
    const password_confirmation = $('#password_confirmation').val();

    if(!name || !email ||!password ||!password_confirmation){
        alert('Please fill all the feilds');
        return;
    }

    if (password !== password_confirmation){
        alert('Password is not matched');
        return;
    }

    // fetch('/api/register', {
    //     method : "POST",
    //     header : {
    //         "Content-Type": 'application/json'
    //     },
    //     body : JSON.stringify({
    //         name : name,
    //         email : email,
    //         password : password,
    //         password_confirmation : password_confirmation
    //     })
    // })
    // .then(async respose=>{
    //     if(!response.ok){
    //         const errorData = await response.json();
    //         throw new Error(errorData.message || 'Registration failed');
    //     }
    //     return response.json();
    // })
    // .then(data=>{
    //     consele.log("Registration Successful": data);
    //     setWithExpiry('token', data.token, 3600000);
    //     window.Location.href='/login';
    // })
    // .catch(error=>{
    //     console.error('Error: ',error);
    //     alert(error.message || 'Something went wrong');
    // });

    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-500 via-pink-500 to-red-500">

  <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Create Account</h1>

    <form id="register-form" class="space-y-4">
      <input type="text" id="name" placeholder="Full Name" required
             class="w-full p-3 border-2 border-transparent focus:border-pink-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300">

      <input type="email" id="email" placeholder="Email" required
             class="w-full p-3 border-2 border-transparent focus:border-purple-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-300">

      <input type="password" id="password" placeholder="Password" required
             class="w-full p-3 border-2 border-transparent focus:border-green-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-300">

      <input type="password" id="password_confirmation" placeholder="Confirm Password" required
             class="w-full p-3 border-2 border-transparent focus:border-yellow-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-300">

      <button type="submit" id="register-button"
              class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-red-500 text-white font-bold py-3 rounded-lg hover:opacity-90 transition">
        Register
      </button>
    </form>

    <p class="text-center text-gray-500 mt-4">
      Already have an account?
      <a href="{{ route('auth.login') }}" class="text-pink-600 font-semibold hover:underline">Login</a>
    </p>
  </div>

  <script>
    document.getElementById('register-button').addEventListener('click', function(event) {
      event.preventDefault();

      const name = $('#name').val();
      const email = $('#email').val();
      const password = $('#password').val();
      const password_confirmation = $('#password_confirmation').val();

      if (!name || !email || !password || !password_confirmation) {
        alert('Please fill all fields');
        return;
      }

      if (password !== password_confirmation) {
        alert('Passwords do not match');
        return;
      }

      fetch('/api/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          name: name,
          email: email,
          password: password,
          password_confirmation: password_confirmation
        })
      })
      .then(async response => {
        if (!response.ok) {
          const errorData = await response.json();
          throw new Error(errorData.message || 'Registration failed');
        }
        return response.json();
      })
      .then(data => {
        console.log('Registration successful:', data);
        setWithExpiry('token', data.token, 3600000); // store token for 1 hour
        window.location.href = '/login'; // redirect to dashboard
      })
      .catch(error => {
        console.error('Error:', error);
        alert(error.message || 'Something went wrong');
      });
    });

    function setWithExpiry(key, value, ttl) {
      const now = new Date();
      const item = {
        value: value,
        expiry: now.getTime() + ttl,
      };
      localStorage.setItem(key, JSON.stringify(item));
    }
  </script>
</body>
</html>
</script>