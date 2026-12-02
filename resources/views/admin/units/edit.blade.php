@extends('admin.layouts.admin')
@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">{{ __('cms.units.heading') }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.units.update', $unit->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="row">
                    <div class="tab-content mt-3" id="languageTabContent">
                        <div class="fade show" id="" role="tabpanel">
                            <label class="form-label">{{ __('cms.units.name') }}</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $unit->name ?? '') }}">
                        </div>
                    </div>
                </div>
                <button type="submit" class="mt-3 btn btn-primary">
                    {{ __('cms.units.update') }}
                </button>
            </form>
        </div>
    </div>
@endsection
