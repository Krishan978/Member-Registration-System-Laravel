<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
</head>
<body>

<h2>Edit Member</h2>

<form action="{{ route('members.update', $member->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>Name <input type="text" name="name" value="{{ $member->name }}"></p>
    <p>NIC <input type="text" name="nic" value="{{ $member->nic }}"></p>
    <p>Telephone <input type="text" name="tel" value="{{ $member->tel }}"></p>
    <p>Gender:
        <input type="radio" name="gender" value="Male" {{ $member->gender=='Male'?'checked':'' }}> Male
        <input type="radio" name="gender" value="Female" {{ $member->gender=='Female'?'checked':'' }}> Female
    </p>
    <p>Address <input type="text" name="address" value="{{ $member->address }}"></p>

    <button type="submit">Update</button>
    <a href="/">Cancel</a>
</form>

</body>
</html>
