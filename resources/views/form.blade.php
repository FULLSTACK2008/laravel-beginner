<form action="/table" method="post">
    @csrf
<input type="text" name="last_name" placeholder="last_name"><br>
<input type="text" name="first_name" placeholder="first_name"><br>
<input type="date" name="dob" placeholder="date of birth">
<input type="submit" name="submit">


</form>