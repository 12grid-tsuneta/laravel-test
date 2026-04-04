@extends('layouts.app')

@section('title', 'タスク管理')

@section('styles')
    .form-group {
        margin-bottom: 30px;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .form-group input[type="text"] {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
        margin-bottom: 10px;
    }

    .form-group input[type="text"]:focus {
        border-color: #3498db;
    }

    .form-group textarea {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
        resize: vertical;
        min-height: 60px;
        margin-bottom: 10px;
    }

    .form-group textarea:focus {
        border-color: #3498db;
    }

    .form-row {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .form-row select {
        padding: 10px 15px;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        background: #fff;
    }

    .btn-add {
        background-color: #3498db;
        color: #fff;
    }

    .btn-delete {
        background-color: #e74c3c;
        color: #fff;
        padding: 6px 12px;
        font-size: 13px;
    }

    .task-list {
        list-style: none;
    }

    .task-item {
        background: #fff;
        padding: 16px;
        margin-bottom: 8px;
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .task-header {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .task-title {
        flex: 1;
        font-size: 16px;
        font-weight: bold;
    }

    .task-title.done {
        text-decoration: line-through;
        color: #999;
    }

    .task-description {
        margin-top: 8px;
        padding-left: 4px;
        font-size: 14px;
        color: #666;
        line-height: 1.5;
    }

    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        color: #fff;
    }

    .badge-not-started {
        background-color: #95a5a6;
    }

    .badge-in-progress {
        background-color: #f39c12;
    }

    .badge-done {
        background-color: #27ae60;
    }

    .status-select {
        padding: 4px 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .empty-message {
        text-align: center;
        color: #999;
        padding: 20px;
    }
@endsection

@section('content')
    <h1 style="text-align: center; margin-bottom: 30px; font-size: 24px; color: #2c3e50;">タスク管理</h1>

    <form action="{{ route('tasks.store') }}" method="POST" class="form-group">
        @csrf
        <input type="text" name="title" placeholder="タスクのタイトル" value="{{ old('title') }}">
        <textarea name="description" placeholder="説明（任意）">{{ old('description') }}</textarea>
        <div class="form-row">
            <select name="status">
                <option value="not_started" {{ old('status', 'not_started') === 'not_started' ? 'selected' : '' }}>未着手</option>
                <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>対応中</option>
                <option value="done" {{ old('status') === 'done' ? 'selected' : '' }}>完了</option>
            </select>
            <button type="submit" class="btn btn-add">追加</button>
        </div>
    </form>

    @if ($tasks->isEmpty())
        <p class="empty-message">タスクはまだありません。</p>
    @else
        <ul class="task-list">
            @foreach ($tasks as $task)
                <li class="task-item">
                    <div class="task-header">
                        <span class="badge badge-{{ str_replace('_', '-', $task->status) }}">
                            @switch($task->status)
                                @case('not_started') 未着手 @break
                                @case('in_progress') 対応中 @break
                                @case('done') 完了 @break
                            @endswitch
                        </span>

                        <span class="task-title {{ $task->status === 'done' ? 'done' : '' }}">
                            {{ $task->title }}
                        </span>

                        <form action="{{ route('tasks.update', $task) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="title" value="{{ $task->title }}">
                            <input type="hidden" name="description" value="{{ $task->description }}">
                            <select name="status" class="status-select" onchange="this.form.submit()">
                                <option value="not_started" {{ $task->status === 'not_started' ? 'selected' : '' }}>未着手</option>
                                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>対応中</option>
                                <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>完了</option>
                            </select>
                        </form>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">削除</button>
                        </form>
                    </div>

                    @if ($task->description)
                        <div class="task-description">{{ $task->description }}</div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
@endsection
