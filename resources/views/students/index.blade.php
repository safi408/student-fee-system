<a href="{{ route('students.create') }}">Add Student</a>
@if(session('success'))
    <div style="color: green; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="color: red; font-weight: bold;">
        {{ session('error') }}
    </div>
@endif
<table border="1">
<tr>
<th>Name</th>
<th>Class</th>
<th>Fee</th>
<th>Status</th>
<th>Action</th>
</tr>

@foreach($students as $student)
<tr>
<td>{{ $student->name }}</td>
<td>{{ $student->class }}</td>
<td>{{ $student->fee_amount }}</td>
<td>{{ $student->payment_status }}</td>
<td>

@if($student->payment_status == 'unpaid')
<form action="{{ route('students.cash', $student->id) }}" method="POST">
@csrf
<button>Pay Cash</button>
</form>

<form action="{{ route('students.checkout', $student->id) }}" method="POST">
    @csrf
    <button type="submit">Pay Online</button>
</form>
@endif

</td>
</tr>
@endforeach
</table>