<!DOCTYPE html>
<html>
<head>
    <title>Member Registration</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<h1>Member Registration</h1>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<form action="{{ route('submit') }}" method="POST">
    @csrf
    <fieldset>
        <p>Name <input type="text" name="name"></p>
        <p>NIC <input type="text" name="nic"></p>
        <p>Telephone <input type="text" name="tel"></p>
        <p>Gender:
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female"> Female
        </p>
        <p>Address <input type="text" name="address"></p>
        <p>
            <input type="submit" value="Submit">
            <input type="reset" value="Clear">
        </p>
    </fieldset>
</form>

<hr>

<h2>Enrolled Members</h2>

@if($members->count() > 0)
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>NIC</th>
            <th>Telephone</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Actions</th> <!-- ✅ NEW -->
        </tr>
    </thead>
    <tbody>
        @foreach($members as $member)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $member->name }}</td>
            <td>{{ $member->nic }}</td>
            <td>{{ $member->tel }}</td>
            <td>{{ $member->gender }}</td>
            <td>{{ $member->address }}</td>
            <td>
                <!-- ✅ Edit Button -->
                <a href="{{ route('members.edit', $member->id) }}">
                    <button type="button">Edit</button>
                </a>

                <!-- ✅ Delete Button -->
                <form action="{{ route('members.destroy', $member->id) }}"
                      method="POST"
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this member?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- ✅ Print Button -->
<br>
<a href="{{ route('members.print') }}" target="_blank">
    <button type="button">Print Members</button>
</a>

@else
    <p>No members enrolled yet.</p>
@endif

@if ($errors->any())
    <div style="color: red">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

</body>
</html>
