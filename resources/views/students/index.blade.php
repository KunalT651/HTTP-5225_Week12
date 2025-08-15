@extends('layouts.app')

@section('content')
    <h1>Student Management Dashboard</h1>
    
    <div class="action-bar">
        <h2 style="margin: 0; color: #4a5568; font-size: 1.5rem;">Student Records</h2>
        <a href="{{ route('students.create') }}" class="btn">Add New Student</a>
    </div>

    <div class="student-list">
        @if($students->count() > 0)
            @foreach ($students as $student)
                <div class="student-item">
                    <div class="student-info">
                        <div class="student-name">{{ $student->fname }} {{ $student->lname }}</div>
                        <div class="student-email">{{ $student->email }}</div>
                    </div>
                    <div class="student-actions">
                        <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="btn">Edit</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <div style="text-align: center; padding: 40px; color: #718096;">
                <h3>No students found</h3>
                <p>Start by adding your first student!</p>
                <a href="{{ route('students.create') }}" class="btn">Add First Student</a>
            </div>
        @endif
    </div>
@endsection