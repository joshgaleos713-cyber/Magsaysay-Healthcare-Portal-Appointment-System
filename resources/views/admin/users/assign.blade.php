@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h1>Assign Admin for {{ $user->name }}</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.users.updateAssignment', $user->id) }}">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="assigned_admin_id">Assigned Admin</label>
                <select name="assigned_admin_id" id="assigned_admin_id" class="form-control">
                    <option value="">-- None --</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ $user->assigned_admin_id == $admin->id ? 'selected' : '' }}>{{ $admin->name }} ({{ $admin->email }})</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary mt-3">Save</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-3">Back</a>
        </form>
    </div>
@endsection

