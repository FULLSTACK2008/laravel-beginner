<x-layout>
<div>
<table border="1" cellpadding="10">
<thead>
<tr>
 <th>last name</th>
 <th>firts name</th>
 <th>dob</th>
 <th colspan="2">Action</th>
</tr>
</thead>
<tbody>
@foreach ($students as $student)
<tr>
<td>{{$student['last_name']}}</td>
<td>{{$student['first_name']}}</td>
<td>{{$student['dob']}}</td>
<td><a href="/students/{{$student['id']}}">Update</a></td>
<td>
    <form action="/students/{{$student['id']}}" method="post" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-primary">Delete</button>
    </form>
</td>
</tr>
@endforeach
</tbody>
</table>

</div>

</x-layout>