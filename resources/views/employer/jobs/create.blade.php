@extends('layouts.app')

@section('title', 'Post a job')

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('employer.jobs.index') }}">Postings</a><span class="sep">/</span>
            <span class="current">New posting</span>
        </nav>
        <h1 style="font-size:1.35rem">Post a job</h1>
        <p class="page-sub">Submit for review to send it to the platform team — approved postings go live on the public job board immediately.</p>
    </div>
</div>

<div class="card card-pad" style="max-width:860px">
    <form method="POST" action="{{ route('employer.jobs.store') }}">
        @csrf
        @include('employer.partials.job-form', ['job' => null])
        <div class="flex gap-3 justify-end mt-6">
            <a href="{{ route('employer.jobs.index') }}" class="btn btn-ghost">Cancel</a>
            <button class="btn btn-secondary" type="submit" name="action" value="draft">
                <svg class="icon"><use href="#i-file-text"/></svg> Save as draft
            </button>
            <button class="btn btn-primary" type="submit" name="action" value="submit"
                    data-confirm="Submit this posting for platform review?">
                <svg class="icon"><use href="#i-send"/></svg> Submit for review
            </button>
        </div>
    </form>
</div>
@endsection