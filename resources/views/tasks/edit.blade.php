@extends('layout')

@section('title', 'Edit Task')

@section('content')
    <h1>Edit Task</h1>

    @if($errors->any())
        <div style="color:red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/tasks/{{ $task->id }}">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ old('title', $task->title) }}" required>
        <br><br>
        <textarea name="description" placeholder="Description">{{ old('description', $task->description) }}</textarea>
        <br><br>
        <button type="submit">Update Task</button>
    </form>
@endsection
