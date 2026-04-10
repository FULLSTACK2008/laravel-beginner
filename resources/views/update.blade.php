<x-layout>
<div class="container mt-5">
    <h1>Update Student</h1>
    <form action="/students/{{$id}}" method="post">
        @csrf
        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $student['first_name']) }}" required>
        </div>
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $student['last_name']) }}" required>
        </div>
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob', $student['dob']) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="/" class="btn btn-secondary">Back to List</a>
    </form>
</div>
</x-layout> 