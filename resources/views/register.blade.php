<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="container">

        <h1>Register New Account</h1>

        {{-- MENSAJE SUCCESS --}}
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        {{-- FORMULARIO --}}
        <form action="{{ url('/register') }}" method="POST">

            @csrf

            {{-- NOMBRE --}}
            <input
                type="text"
                name="name"
                placeholder="First Name"
                required
            >

            {{-- EMAIL --}}
            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            {{-- PASSWORD --}}
            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            {{-- CONFIRM PASSWORD --}}
            <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm Password"
                required
            >

            {{-- CARRERAS --}}
            <select name="career_id" required>

                <option value="">
                    Select Career
                </option>

                @foreach($careers as $career)

                    <option value="{{ $career->id }}">
                        {{ $career->name }}
                    </option>

                @endforeach

            </select>

            {{-- CHECKBOX --}}
            <div class="checkbox">

                <label>

                    <input
                        type="checkbox"
                        name="terms_accepted"
                        required
                    >

                    Remember me

                </label>

            </div>

            {{-- BOTÓN --}}
            <button type="submit">

                SIGN IN

            </button>

        </form>

    </div>

</body>

</html>