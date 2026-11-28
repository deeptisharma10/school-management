<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Student</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Admission Number</label>
        <input type="text" name="admission_no"
            value="{{ old('admission_no', $student->admission_no) }}" required>

        <label>Student Name</label>
        <input type="text" name="name"
            value="{{ old('name', $student->name) }}" required>

        <label>Class</label>
        <input type="text" name="class_name"
            value="{{ old('class_name', $student->class_name) }}" required>

        <label>Section</label>
        <input type="text" name="section"
            value="{{ old('section', $student->section) }}">

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth"
            value="{{ old('date_of_birth', $student->date_of_birth) }}">

        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ old('gender', $student->gender) == 'Other' ? 'selected' : '' }}>Other</option>
        </select>

        <label>Guardian Name</label>
        <input type="text" name="guardian_name"
            value="{{ old('guardian_name', $student->guardian_name) }}">

        <label>Phone Number</label>
        <input type="text" name="phone"
            value="{{ old('phone', $student->phone) }}">

        <label>Address</label>
        <textarea name="address">{{ old('address', $student->address) }}</textarea>

        <button type="submit">Update Student</button>

        <a href="{{ route('students.index') }}">Cancel</a>
    </form>

</div>

</body>
</html>