@extends('layout')

@section('title','Edit Employee')

@section('content')
<h3 style="color: #5a6c7d; margin-bottom: 20px;">Edit Employee</h3>
<form action="index.php?action=update" method="post">
    <input type="hidden" name="id" value="{{ $employee['id'] }}" />
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; color: #555; font-weight: 500;">Name</label>
        <input type="text" name="name" value="{{ $employee['name'] }}" required />
    </div>
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; color: #555; font-weight: 500;">Job Title</label>
        <input type="text" name="title" value="{{ $employee['title'] }}" required />
    </div>
    <div style="margin-bottom: 20px;">
        <label style="display: block; margin-bottom: 5px; color: #555; font-weight: 500;">Skills</label>
        <input type="text" name="skills" value="{{ $employee['skills'] }}" required />
    </div>
    <button type="submit">✅ Update Employee</button>
    <a href="index.php" style="margin-left: 10px;">Cancel</a>
</form>
@endsection

