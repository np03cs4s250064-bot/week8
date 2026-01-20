@extends('layout')

@section('title','Employee Database')

@section('content')
<a href="index.php?action=create" class="add-employee">+ Add Employee</a>
<ul>
    @foreach ($employees as $e)
    <li>
        <div>
            <strong>{{ $e['name'] }}</strong> - {{ $e['title'] }}
        </div>
        <div style="margin-top: 8px;">
            <strong style="font-size: 14px; color: #666;">Skills:</strong>
            <ul>
                @foreach (explode(',', $e['skills']) as $skill)
                <li>{{ trim($skill) }}</li>
                @endforeach
            </ul>
        </div>
        <div class="actions">
            <a href="index.php?action=edit&id={{ $e['id'] }}">✏️ Edit</a>
            <a href="index.php?action=delete&id={{ $e['id'] }}" style="color: #c0392b;" onclick="return confirm('Are you sure you want to delete this employee?')">🗑️ Delete</a>
        </div>
    </li>
    @endforeach
</ul>
@endsection

