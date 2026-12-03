@extends('layouts.app')

@section('title', 'Create course')

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('instructor.courses.index') }}">Courses</a><span class="sep">/</span>
            <span class="current">New course</span>
        </nav>
        <h1 style="font-size:1.35rem">Create a course</h1>
        <p class="page-sub">New courses are saved as drafts. Add lessons and an exam, then submit for review.</p>
    </div>
</div>

<div class="card card-pad" style="max-width:860px">
    <form method="POST" action="{{ route('instructor.courses.store') }}" enctype="multipart/form-data">
        @csrf
        @include('instructor.partials.course-form', ['course' => null])
        <div class="flex gap-3 justify-end mt-6">
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-ghost">Cancel</a>
            <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-check"/></svg> Create course</button>
        </div>
    </form>
</div>
@endsection