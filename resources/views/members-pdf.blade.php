<!DOCTYPE html>
<html>
<head>
    <title>Enrolled Members</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background-color: #eee;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Enrolled Members</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>NIC</th>
            <th>Telephone</th>
            <th>Gender</th>
            <th>Address</th>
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
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
