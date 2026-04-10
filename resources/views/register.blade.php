<title>Welcome to register page</title>
<x-layout>
<div class="container mt-5">
    <h1>Register</h1>
    <form action="/signUp" method="post">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" class="form-control" name="name" value="{{ old('name') }}" placeholder="Your name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Your email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" class="form-control" name="password" placeholder="Password" required>
        </div>
        <div class="form-group">
            <label for="pass">Confirm Password</label>
            <input type="password" id="pass" class="form-control" name="pass" placeholder="Confirm password" required>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</div>
</x-layout>
