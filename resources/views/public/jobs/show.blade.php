@extends('layouts.public')

@section('title', $job->title.' — '.$job->organization?->name.' | '.$siteName)
@section('meta_description', Str::limit(strip_tags($job->description), 150))

@section('content')
<section class="section" style="padding-top:56px">
    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Home</a><span class="sep">/</span>
            <a href="{{ route('jobs.index') }}">Jobs</a><span class="sep">/</span>
            <span class="current">{{ Str::limit($job->title, 50) }}</span>
        </nav>

        <div class="grid gap-8" style="grid-template-columns:1.6fr 1fr;align-items:start">
            {{-- ============================ MAIN ============================ --}}
            <div>
                <div class="card card-pad mb-6">
                    <div class="flex items-start gap-4 flex-wrap">
                        <div class="job-logo" style="width:64px;height:64px;font-size:1.2rem">
                            @if($job->organization?->logo)
                                <img src="{{ asset('storage/'.$job->organization->logo) }}" alt="">
                            @else
                                {{ strtoupper(substr($job->organization?->name ?? 'W', 0, 2)) }}
                            @endif
                        </div>
                        <div class="flex-1" style="min-width:240px">
                            <h1 style="font-size:1.6rem;margin-bottom:6px">{{ $job->title }}</h1>
                            <div class="flex items-center gap-3 flex-wrap text-sm text-muted">
                                <span class="fw-6" style="color:var(--text)">{{ $job->organization?->name }}</span>
                                <span>·</span>
                                <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-map-pin"/></svg> {{ $job->location }}</span>
                                @if($job->posted_at)<span>·</span><span>Posted {{ $job->posted_at->diffForHumans() }}</span>@endif
                                @if($job->views_count)<span>·</span><span>{{ number_format($job->views_count) }} views</span>@endif
                            </div>
                        </div>
                        @if($job->workplace === 'remote')
                            <span class="badge badge-info badge-lg"><svg class="icon icon-sm"><use href="#i-globe"/></svg> Remote</span>
                        @else
                            <span class="badge badge-lg">{{ ucfirst($job->workplace) }}</span>
                        @endif
                    </div>

                    <div class="grid grid-4 gap-3 mt-6">
                        @foreach([
                            ['briefcase', str_replace('_', ' ', ucfirst($job->employment_type))],
                            ['trending-up', ucfirst($job->experience_level).' level'],
                            ['dollar', $job->salaryRangeLabel()],
                            ['users', $job->vacancies.' opening'.($job->vacancies == 1 ? '' : 's')],
                        ] as [$icon, $text])
                            <div class="flex items-center gap-2 text-sm" style="color:var(--text-2)">
                                <span class="stat-icon brand" style="width:34px;height:34px;flex:none"><svg class="icon icon-sm"><use href="#i-{{ $icon }}"/></svg></span>
                                <span>{{ $text }}</span>
                            </div>
                        @endforeach
                    </div>

                    @if(!$job->isOpen())
                        <div class="alert alert-warning mt-6" style="margin-bottom:0">
                            <svg class="icon"><use href="#i-alert"/></svg>
                            <span>This posting is no longer accepting applications. Browse <a href="{{ route('jobs.index') }}">similar open roles</a>.</span>
                        </div>
                    @endif
                </div>

                <div class="card card-pad mb-6">
                    <h2 style="font-size:1.2rem">Role description</h2>
                    <div class="mt-3" style="color:var(--text-2);white-space:pre-line;font-size:.93rem">{{ $job->description }}</div>
                </div>

                @if($job->linesOf($job->requirements))
                    <div class="card card-pad">
                        <h2 style="font-size:1.2rem">Requirements</h2>
                        <ul class="price-list mt-4">
                            @foreach($job->linesOf($job->requirements) as $req)
                                <li style="color:var(--text-2)"><svg class="icon"><use href="#i-check"/></svg> {{ $req }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- ============================ SIDE ============================ --}}
            <div style="position:sticky;top:88px">
                <div class="card card-pad mb-6">
                    <h3 style="font-size:1.05rem">Apply for this role</h3>

                    @if($application)
                        <div class="alert alert-info mt-3" style="margin-bottom:12px">
                            <svg class="icon"><use href="#i-check-circle"/></svg>
                            <span>You applied {{ $application->applied_at?->diffForHumans() ?? 'recently' }}.</span>
                        </div>
                        <x-status-badge :status="$application->status"/>
                        @if($application->cv_file)
                            <p class="text-xs text-muted mt-3" style="margin-bottom:0">Your application is private — only {{ $job->organization?->name }} and the {{ $siteName }} trust team can access your CV.</p>
                        @endif
                    @elseif(!auth()->check())
                        <p class="text-sm text-muted mt-2">Sign in to apply. Your profile, certificates and CV travel with the application.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-3"><svg class="icon"><use href="#i-user"/></svg> Sign in to apply</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary btn-block mt-2">Create free account</a>
                    @else
                        @if(in_array(auth()->user()->role, ['employer', 'admin']))
                            <p class="text-sm text-muted mt-2">Applications are for learner accounts. You are signed in as {{ auth()->user()->role }}.</p>
                        @else
                            <form method="POST" action="{{ route('jobs.apply', $job) }}" enctype="multipart/form-data" class="mt-3" id="applyForm">
                                @csrf
                                <div class="form-group">
                                    <label class="label" for="cv">CV / Résumé <span class="req">*</span></label>
                                    <label class="file-drop" for="cv">
                                        <svg class="icon fd-icon"><use href="#i-upload"/></svg>
                                        <span id="cvName">Click to upload — PDF, DOC or DOCX (max {{ round(config('wazifiq.uploads.cv_max_kb') / 1024, 0) }} MB)</span>
                                        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                                    </label>
                                    @error('cv')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="label" for="cover_letter">Cover letter <span class="text-muted text-xs">(optional)</span></label>
                                    <textarea class="textarea" id="cover_letter" name="cover_letter" rows="4" maxlength="4000" placeholder="Tell them why you are a great fit…">{{ old('cover_letter') }}</textarea>
                                    @error('cover_letter')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                                <button class="btn btn-primary btn-block" type="submit" data-confirm="Submit your application to {{ $job->organization?->name }}?">
                                    Submit application <svg class="icon"><use href="#i-send"/></svg>
                                </button>
                            </form>
                            <script>
                                document.getElementById('cv')?.addEventListener('change', function () {
                                    const el = document.getElementById('cvName');
                                    if (this.files[0]) el.textContent = this.files[0].name;
                                });
                            </script>
                        @endif
                    @endif
                </div>

                <div class="card card-pad mb-6">
                    <h3 style="font-size:1.05rem">About {{ $job->organization?->name }}</h3>
                    @if($job->organization?->description)
                        <p class="text-sm text-muted mt-2">{{ Str::limit($job->organization->description, 220) }}</p>
                    @endif
                    <div class="flex flex-col gap-2 mt-4 text-sm">
                        @if($job->organization?->location)
                            <span class="flex items-center gap-2 text-muted"><svg class="icon icon-sm"><use href="#i-map-pin"/></svg> {{ $job->organization->location }}</span>
                        @endif
                        @if($job->organization?->website)
                            <a href="{{ $job->organization->website }}" target="_blank" rel="noopener" class="flex items-center gap-2"><svg class="icon icon-sm"><use href="#i-external"/></svg> Company website</a>
                        @endif
                        @if($job->organization?->email)
                            <span class="flex items-center gap-2 text-muted"><svg class="icon icon-sm"><use href="#i-mail"/></svg> {{ $job->organization->email }}</span>
                        @endif
                    </div>
                    <div class="divider"></div>
                    <span class="badge badge-success"><svg class="icon icon-sm"><use href="#i-shield"/></svg> Verified employer</span>
                </div>

                @if($job->expires_at)
                    <p class="text-xs text-faint text-center">This posting expires {{ $job->expires_at->format('M j, Y') }}.</p>
                @endif
            </div>
        </div>

        {{-- Similar jobs --}}
        @if($similar->isNotEmpty())
            <div class="mt-12">
                <h2 style="font-size:1.3rem" class="mb-4">Similar open roles</h2>
                <div class="grid grid-3 gap-4">
                    @foreach($similar as $sim)
                        <x-job-card :job="$sim"/>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection