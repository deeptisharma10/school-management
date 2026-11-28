<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>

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

        label {
            font-weight: bold;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Register New Student</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Admission Number *</label>
        <input type="text" name="admission_no" value="{{ old('admission_no') }}" required>

        <label>Student Name *</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Class *</label>
        <input type="text" name="class_name" value="{{ old('class_name') }}" required>

        <label>Section</label>
        <input type="text" name="section" value="{{ old('section') }}">

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">

        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Guardian Name</label>
        <input type="text" name="guardian_name" value="{{ old('guardian_name') }}">

        <label>Phone Number</label>
        <input type="text" name="phone" value="{{ old('phone') }}">

        <label>Address</label>
        <textarea name="address">{{ old('address') }}</textarea>

        <button type="submit">Save Student</button>

    </form>

</div>

</body>
</html>