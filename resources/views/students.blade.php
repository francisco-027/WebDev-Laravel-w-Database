<h2>LISTS OF STUDENTS</h2>
<div class="student-table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Student ID</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{$student->id}}</td>
                <td>{{$student->name}}</td>
                <td>{{$student->studentID}}</td>
                <td>{{$student->course}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<style>
    /**/
</style>