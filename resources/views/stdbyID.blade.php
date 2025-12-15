<h2>STUDENT INFORMATION</h2>
@if($students)
    <div>
        <p>Name: {{$students->name}}</p>
        <p>Student ID: {{$students->studentID}}</p>
        <p>Course: {{$students->course}}</p>
    </div>
@else
    <p>Student not found. 😔</p>
@endif