<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f8fafc;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #e2e8f0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Students Management</h1>

        <a href="{{ route('students.create') }}" class="add-btn">
            + Add Student
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($students->isEmpty())
        <p>No students have been added yet.</p>
    @else

        <table>
            <thead>
                <tr>
                    <th>Admission No.</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->admission_no }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->class_name }}</td>
                        <td>{{ $student->section ?? '—' }}</td>
                        <td>{{ $student->phone ?? '—' }}</td>
                        <td>
    <a href="{{ route('students.edit', $student->id) }}">Edit</a>
    <form action="{{ route('students.destroy', $student->id) }}"
          method="POST"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this student?');">

        @csrf
        @method('DELETE')

        <button type="submit"
                style="background:red; color:white; border:none; padding:7px 12px; cursor:pointer;">
            Delete
        </button>
    </form>
</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</body>
</html>