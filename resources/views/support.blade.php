@extends('layouts.student.master')
@section('main')
    @php
        $user = App\Models\User::find(2);
    @endphp

    <main>
        <div class="slider-starter">
            <div class="container">
                <section class="">
                    <!-- Bootstrap Grid Container -->
                    <div class="row gy-4">
                        <div class="col-12">
                            <div class="card text-center shadow-sm">
                                <div class="card-body">
                                    <!-- Contact Icon -->
                                    <div class="mb-2">
                                        <i class="fas fa-headset fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="card-title">SkillSider Support</h5>
                                    <p class="card-text">
                                        If you need any kind of information or want to ask a question, please feel free to contact us on the WhatsApp number given below.
                                    </p>
                                    <h5 class="card-title">
                                        <span  class="text-success text-decoration-none">
                                            <i class="fab fa-whatsapp"></i> {{$user->phone}}
                                        </span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    
@endsection
