@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="fas fa-user me-2"></i>User Details</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-user text-white fa-2x"></i>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">ID:</div>
                    <div class="col-sm-8">{{ $user->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Name:</div>
                    <div class="col-sm-8">{{ $user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Email:</div>
                    <div class="col-sm-8">{{ $user->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Created:</div>
                    <div class="col-sm-8">{{ $user->created_at->format('F d, Y \a\t h:i A') }}</div>
                </div>
                <div class="row">
                    <div class="col-sm-4 fw-bold">Last Updated:</div>
                    <div class="col-sm-8">{{ $user->updated_at->format('F d, Y \a\t h:i A') }}</div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary me-md-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to List
                    </a>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning me-md-2">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection