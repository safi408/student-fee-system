<form action="{{ route('students.store') }}" method="POST">
    @csrf
    Name: <input type="text" name="name"><br>
    Class: <input type="text" name="class"><br>
    Fee Amount: <input type="number" name="fee_amount"><br>
    <button type="submit">Save</button>
</form>