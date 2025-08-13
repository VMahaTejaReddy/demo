@extends("layouts.default")
@section("title", "Login")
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
            Welcome Back
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('loginPost') }}">
                @csrf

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

                <button type="submit" class="btn btn-info text-white w-100 fw-semibold">Login</button>
            </form>
        </div>
        <div class="text-center py-3 bg-light rounded-bottom-4">
            <a href="{{ route('register') }}" class="text-decoration-none text-info">Don't have an account? Register</a>
        </div>
    </div>
</div>
@endsection

<script>
    // Add any necessary JavaScript here

    document.getElementById('login-button').addEventListener('click', function(event) {
        event.preventDefault();
     var email=$('#email').val();
     var password=$('#password').val();
     if(email=='' || password==''){
        alert('Please fill all fields');
        return;
     }

    fetch('/api/login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  //  'Authorization': 'Bearer YOUR_API_TOKEN' // Optional, if API requires auth
  },
  body: JSON.stringify({
    email: email,
    password: password
  })
})
.then(async response => {
    if (!response.ok) {
      const errorData = await response.json(); // Get error message from server
      throw new Error(errorData.message || 'Login failed');
    }
    return response.json(); // Parse JSON body
  })
  .then(data => {
    console.log('Login successful:', data);
    setWithExpiry('token', data.token, 3600000); // Set token with 1 hour expiry
    window.location.href = '/dashboard'; // Redirect to dashboard
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Login failed. Please try again.');
  });


});

function setWithExpiry(key, value, ttl) {
  const now = new Date();

  const item = {
    value: value,
    expiry: now.getTime() + ttl, // ttl in milliseconds
  };

  localStorage.setItem(key, JSON.stringify(item));
}

</script>

