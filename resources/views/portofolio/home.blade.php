@extends('portofolio.layout')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h2>I am Designer</h2>
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->short_bio }}</p>

                <a href="#projects" class="btn btn-primary btn-sm">
                    Portfolio
                </a>
            </div>

            <div class="col-md-6 text-center">
                <div class="hero-img"></div>
            </div>

        </div>
    </div>
</section>



{{-- ================= SKILLS ================= --}}
<section id="skills" class="skills">
    <div class="container">

        <h3 class="text-center mb-4">SKILLS</h3>

        <div class="row">

            @foreach($skills as $skill)
                <div class="col-md-4 mb-3">

                    <div class="skill-card">
                        <h5>{{ $skill->skill_name }}</h5>

                        <p class="mb-1">
                            {{ $skill->proficiency_level }}
                        </p>

                        <span class="badge bg-dark">
                            {{ $skill->category }}
                        </span>
                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>



{{-- ================= EXPERIENCE ================= --}}
<section id="experience" class="experience">
    <div class="container text-center">

        <h3>EXPERIENCE</h3>

        <div class="mt-3">

            @foreach($experiences as $exp)

                <p class="mb-2">

                    <strong>{{ $exp->position_title }}</strong>

                    - {{ $exp->organization_name }}

                    <br>

                    <small class="text-muted">
                        {{ $exp->start_date }}
                        -
                        {{ $exp->is_current ? 'Present' : $exp->end_date }}
                    </small>

                </p>

            @endforeach

        </div>

    </div>
</section>



{{-- ================= PROJECTS ================= --}}
<section id="projects" class="projects">
    <div class="container">

        <h3 class="text-center mb-4">PROJECTS</h3>

        <div class="row">

            @foreach($projects as $project)

                <div class="col-md-4 mb-4">

                    <div class="project-card">

                        {{-- Thumbnail --}}
                        @if($project->thumbnail)

                            <img 
                                src="{{ asset('storage/'.$project->thumbnail) }}"
                                class="project-image mb-3"
                                alt="{{ $project->project_title }}">

                        @endif


                        <h5>{{ $project->project_title }}</h5>

                        <p>
                            {{ Str::limit($project->description,120) }}
                        </p>

                        <div class="mt-2">

                            @if($project->project_url)
                                <a href="{{ $project->project_url }}"
                                   target="_blank"
                                   class="btn btn-sm btn-primary">
                                   Live
                                </a>
                            @endif

                            @if($project->github_url)
                                <a href="{{ $project->github_url }}"
                                   target="_blank"
                                   class="btn btn-sm btn-dark">
                                   Github
                                </a>
                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
</section>


{{-- ================= ABOUT ================= --}}
<section id="about" class="about">
    <div class="container">

        <h3 class="text-center mb-4">ABOUT ME</h3>

        <div class="row align-items-center">

            <div class="col-md-4 text-center">
                <div class="about-img"></div>
            </div>

            <div class="col-md-8">

                <p>
                    {{ $about->description }}
                </p>

                <p class="mb-0">
                    <strong>Location :</strong>
                    {{ $about->location }}
                </p>

            </div>

        </div>

    </div>
</section>



{{-- ================= FOOTER ================= --}}
<section id="contacts" class="footer">
    <div class="container">

        <div class="row">

            <div class="col-md-6">

                <h5>Contact</h5>

                @foreach($contacts as $contact)

                    <p class="mb-1">

                        <strong>
                            {{ $contact->contact_type }} :
                        </strong>

                        {{ $contact->contact_value }}

                    </p>

                @endforeach

            </div>

            <div class="col-md-6 text-end">

                <p class="mb-0">
                    Portfolio © {{ date('Y') }}
                </p>

            </div>

        </div>

    </div>
</section>

@endsection