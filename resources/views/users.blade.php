@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        <div class="card glass-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Laravel 12 CRUD System
                <a href="{{ route('addUsers') }}" class="btn btn-success btn-sm">Add New</a>
            </div>

            @if (Session::has('success'))
                <span class="alert alert-success">{{ Session::get('success') }}</span>
            @endif

            @if (Session::has('fail'))
                <span class="alert alert-danger">{{ Session::get('fail') }}</span>
            @endif

            <div class="card-body">
                <table class="table table-sm table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Registration Date</th>
                            <th>Last Update</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($all_users) > 0)
                            @foreach ($all_users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone_number }}</td>
                                    <td>{{ $user->created_at }}</td>
                                    <td>{{ $user->updated_at }}</td>
                                    <td><a href="/edit/{{ $user->id }}" class="btn btn-primary btn-sm">Edit</a></td>
                                    <td><a href="/delete/{{ $user->id }}" class="btn btn-danger btn-sm">Delete</a></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center">No Users Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
