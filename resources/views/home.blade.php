@extends("layouts.default")
@section("title", "Home")
@section("content")
<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="mb-4 text-light">Welcome to the Home Page</h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection

<script>
    // Add any necessary JavaScript here
    var token=getWithExpiry('token');
   
    document.getElementById('logout-button').addEventListener('click', function() {
        fetch('/api/logout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token // Include the token in the request
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Logout successful:', data);
            localStorage.removeItem('token'); // Clear the token from local storage
            window.location.href = '/login'; // Redirect to login page
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Logout failed. Please try again.');
        });
    });

    function getWithExpiry(key) {
        const itemStr = localStorage.getItem(key);
        if (!itemStr) {
         window.location.href='/login';

        }
        const item = JSON.parse(itemStr);
        const now = new Date();
        if (now.getTime() > item.expiry) {
            localStorage.removeItem(key);
            window.location.href='/login';

        }
        return item.value;
    }
</script> 
