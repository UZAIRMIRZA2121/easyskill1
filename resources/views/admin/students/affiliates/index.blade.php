@extends('layouts.admin.master')
@section('admin')
    <div class="d-flex flex-column flex-column-fluid">

        <style>
            :root {
                --dark-bg: #1e1e1e;
                --dark-card: #2c2c2c;
                --text-color: #f0f0f0;
                --light-grey: #a0a0a0;
                --blue-highlight: #007bff;
            }

            body {
                background-color: var(--dark-bg);
                color: var(--text-color);
                font-family: Arial, sans-serif;
            }

            .container-fluid {
                padding: 20px;
            }

            .header-section {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid var(--dark-card);
                margin-bottom: 20px;
            }

            .header-section h1 {
                font-size: 1.5rem;
                font-weight: 500;
            }

            .step-nav {
                display: flex;
                background-color: var(--dark-card);
                padding: 5px;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .step-item {
                padding: 10px 20px;
                cursor: pointer;
                color: var(--light-grey);
                font-size: 0.9rem;
            }

            .step-item.active {
                background-color: var(--blue-highlight);
                color: #fff;
                border-radius: 5px;
                font-weight: bold;
            }

            .main-content {
                display: flex;
                flex-wrap: wrap;
            }

            .video-player-container {
                position: relative;
                background-color: rgb(255, 254, 254);
                border-radius: 10px;
                overflow: hidden;
                flex-grow: 1;
                aspect-ratio: 16/9;
                /* Keeps video in correct ratio */
            }

            .video-player-container iframe,
            .video-player-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .video-player {
                width: 100%;
                display: block;
            }

            .video-controls {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 100%);
                color: white;
                padding: 10px;
                display: flex;
                flex-direction: column;
            }

            .progress-bar-container {
                width: 100%;
                height: 5px;
                background-color: rgba(255, 255, 255, 0.3);
                border-radius: 5px;
                margin-bottom: 10px;
            }

            .progress-bar-fill {
                height: 100%;
                width: 70%;
                /* Adjust this value to change the progress */
                background-color: var(--blue-highlight);
                border-radius: 5px;
            }

            .control-buttons {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .control-buttons .left-controls {
                display: flex;
                align-items: center;
            }

            .control-buttons .right-controls {
                display: flex;
                align-items: center;
            }

            .control-buttons .icon {
                font-size: 1.2rem;
                margin-right: 10px;
                cursor: pointer;
            }

            .video-time {
                font-size: 0.8rem;
                margin-left: 5px;
            }

            .important-links-section {
                width: 350px;
                background-color: var(--dark-card);
                border-radius: 10px;
                padding: 20px;
                margin-left: 20px;
            }

            .important-links-section h3 {
                font-size: 1.2rem;
                border-bottom: 1px solid #444;
                padding-bottom: 10px;
                margin-bottom: 15px;
            }

            .link-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #444;
                cursor: pointer;
            }

            .link-item:last-child {
                border-bottom: none;
            }

            .link-item:hover {
                background-color: rgba(255, 255, 255, 0.05);
                border-radius: 5px;
            }

            .link-item a {
                color: var(--text-color);
                text-decoration: none;
            }

            .link-item span {
                color: var(--light-grey);
            }

            @media (max-width: 992px) {
                .main-content {
                    display: unset;
                    flex-direction: column;
                }

                .important-links-section {
                    width: 100%;
                    margin-left: 0;
                    margin-top: 20px;
                }
            }

            .mcq-scroll-container {
                max-height: 300px;
                overflow-y: auto;
                padding-right: 10px;
            }
        </style>

        @if (session('message'))
            <div class="alert alert-info">
                {{ session('message') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="header-section">
                <h1>Affiliate Onboarding Process</h1>
                {{-- <div class="dropdown">
                    <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        English
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="#">Spanish</a></li>
                        <li><a class="dropdown-item" href="#">French</a></li>
                    </ul>
                </div> --}}
            </div>
            <div class="step-nav">
                @php
                    // اگر lastPassedTest نہیں ہے تو پہلا module (id = 1) allow کریں
                    $latest_module_id = $lastPassedTest ? $lastPassedTest->module_id + 1 : 1;
                @endphp

                @foreach ($modules as $module)
                    @if ($latest_module_id == $module->id)
                        <a href="{{ route('affiliates.index', ['id' => $module->id]) }}"
                            class="step-item {{ request('id') == $module->id ? 'active' : 'active' }}">
                            Step {{ $loop->iteration }}
                        </a>
                    @else
                        <span class="step-item">
                            Step {{ $loop->iteration }}
                        </span>
                    @endif
                @endforeach
            </div>


            <div class="main-content">
                <div class="video-player-container flex-grow-1 me-lg-4">
                    @php
                        $selectedVideo = null;

                        if (request('video_id')) {
                            $selectedVideo = $affiliateVideos->firstWhere('id', request('video_id'));
                        }

                        // fallback: show first video if no video_id is selected
                        if (!$selectedVideo && $affiliateVideos->count() > 0) {
                            $selectedVideo = $affiliateVideos->first();
                        }
                    @endphp

                    {{-- If mode=test, show MCQs in same structure as Test Management --}}
                    @if (request('mode') === 'test')
                        <div class="card  ">
                            <div class="card-body pt-0 pb-0">
                                <div class="card-header cursor-pointer d-flex justify-content-between">
                                    <div class="card-title m-0">
                                        <h3 class="fw-bold m-0">Test</h3>
                                    </div>
                                    <div class="card-title m-0">
                                        <h2 class="fw-bold m-0">Time remaining: <span id="timer"></span></h2>
                                    </div>
                                </div>
                                <form action="{{ route('affiliate.submit-test') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="module_id" value="{{ request('id') ?? '' }}">

                                    <h2 class="mb-4">Answer the following questions:</h2>

                                    <!-- Scrollable MCQs container -->
                                    <div class="mcq-scroll-container">
                                        @foreach ($affiliateMcqs as $question)
                                            <div class="question-box mb-3">
                                                <p class="form-label mb-2">
                                                    {{ $loop->iteration }}. {{ $question->question }} --- {{ $question->correct_option }}
                                                </p>
                                                <!-- Options -->
                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-3 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="answers[{{ $question->id }}]" value="A"
                                                                id="option_A_{{ $question->id }}">
                                                            <label class="form-check-label fw-bold"
                                                                for="option_A_{{ $question->id }}">
                                                                {{ $question->option_a }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-3 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="answers[{{ $question->id }}]" value="B"
                                                                id="option_B_{{ $question->id }}">
                                                            <label class="form-check-label fw-bold"
                                                                for="option_B_{{ $question->id }}">
                                                                {{ $question->option_b }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-3 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="answers[{{ $question->id }}]" value="C"
                                                                id="option_C_{{ $question->id }}">
                                                            <label class="form-check-label fw-bold"
                                                                for="option_C_{{ $question->id }}">
                                                                {{ $question->option_c }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6 col-lg-3 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="answers[{{ $question->id }}]" value="D"
                                                                id="option_D_{{ $question->id }}">
                                                            <label class="form-check-label fw-bold"
                                                                for="option_D_{{ $question->id }}">
                                                                {{ $question->option_d }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary px-4 py-2 m-3">
                                            Submit Test
                                        </button>
                                    </div>
                                </form>



                            </div>
                        </div>
                    @elseif ($selectedVideo)
                        {{-- Show video if not test mode --}}
                        <iframe class="video-player rounded-3" src="{{ $selectedVideo->url }}"
                            title="{{ $selectedVideo->title }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    @else
                        <img src="https://i.ibb.co/L5hYfT3/image-a7c82d.jpg" class="img-fluid rounded-3"
                            alt="No Video Available" />
                    @endif
                </div>


                <div class="important-links-section">
                    <h3 class="text-light">Important Links</h3>
                    @forelse ($affiliateVideos as $video)
                        <div class="link-item">
                            @if ($video->duration === null)
                                <a href="{{ $video->url }}" target="_blank">
                                    {{ $video->title }} (Link)
                                </a>
                            @else
                                <a
                                    href="{{ route('affiliates.index') }}?id={{ request('id') }}&video_id={{ $video->id }}">
                                    {{ $video->title }} (Video)
                                </a>
                            @endif



                            <span>&gt;</span>
                        </div>
                    @empty
                        <p>No videos available</p>
                    @endforelse

                    {{-- Extra static link for testing --}}
                    <div class="link-item">
                        <a href="{{ route('affiliates.index') }}?id={{ request('id') }}&mode=test">
                            Test Link (Static)
                        </a>
                        <span>&gt;</span>
                    </div>
                </div>

            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
        @if (session('result'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        title: "Test Result",
                        html: `
                    <b>Status:</b> {{ session('result.status') }} <br>
                    <b>Score:</b> {{ session('result.score') }}% <br>
                    <b>Correct:</b> {{ session('result.correct') }} / {{ session('result.total') }}
                `,
                        icon: "{{ session('result.status') === 'Pass' ? 'success' : 'error' }}",
                        confirmButtonText: "OK",
                        confirmButtonColor: "{{ session('result.status') === 'Pass' ? '#198754' : '#dc3545' }}"
                    });
                });
            </script>
        @endif

    @endsection
