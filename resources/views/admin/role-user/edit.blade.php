@extends('admin.layouts.app')
@section('contents')
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update User</h3>
                <div class="card-actions">
                    <a href="{{ route('admin.role-users.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.role-users.update', $role_user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">

                        <div class="mb-3 col-md-12">
                            <label class="form-label required">Name</label>
                            <input type="text" class="form-control" name="name" placeholder="" value="{{ $role_user->name }}">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mb-3 col-md-12">
                            <label class="form-label required">Email</label>
                            <input type="text" class="form-control" name="email" placeholder="" value="{{ $role_user->email }}">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mb-3 col-md-12">
                            <label class="form-label required">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="mb-3 col-md-12">
                            <label class="form-label required">Confirm Password</label>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="">
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="mb-3 col-md-12">
                            <label class="form-label required">Role</label>
                            <select name="role" id="" class="form-control">
                                <option value="">Select</option>
                                @foreach ($roles as $role)
                                @if($role->name == 'Super Admin') @continue @endif
                                <option @selected(in_array($role->name, $role_user->getRoleNames()->toArray())) value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                    </div>

                </form>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary mt-3" onclick="$('form').submit()">Update</button>
            </div>
        </div>
    </div>
    </div>
@endsection
