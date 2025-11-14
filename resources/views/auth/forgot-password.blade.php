<x-guest-layout>
    <style>
        .custom-auth-card {
            width: 50%;
            max-width: 500px;
            margin: 40px auto;
            background: #ffffff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .custom-auth-card {
                width: 90%;
            }
        }

        .custom-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .custom-logo img {
            width: 220px;
        }

        .custom-description {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .custom-status {
            background-color: #e6ffed;
            color: #1e7e34;
            padding: 0.75rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .custom-errors {
            background-color: #ffe6e6;
            color: #cc0000;
            padding: 0.75rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .custom-errors ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .custom-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        .custom-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            transition: border-color 0.2s;
        }

        .custom-input:focus {
            border-color: #007bff;
            outline: none;
        }

        .custom-button {
            width: 100%;
            background-color: #007bff;
            color: #fff;
            padding: 0.75rem;
            font-size: 1rem;
            font-weight: 500;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .custom-button:hover {
            background-color: #0056b3;
        }
    </style>
    <div class="custom-auth-card">
        <div class="custom-logo">
            <a href="{{ route('std.index') }}">
                <img src="{{ asset('assets/images/skillsider_logo.png') }}" alt="Logo">
            </a>
        </div>
        <div class="custom-description">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.') }}
        </div>
        @if (session('status'))
            <div class="custom-status">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="custom-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email" class="custom-label">{{ __('Email Address') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                placeholder="Enter your email" class="custom-input">

            <button type="submit" class="custom-button">
                {{ __('Email Password Reset Link') }}
            </button>
        </form>
    </div>
</x-guest-layout>
