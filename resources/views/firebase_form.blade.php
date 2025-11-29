<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Submit to Firebase</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
        }
        form {
            max-width: 400px;
        }
        label {
            display: block;
            margin-bottom: 0.25rem;
        }
        input {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
        }
        button {
            padding: 0.6rem 1.2rem;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .message {
            margin-bottom: 1rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Submit Data to Firebase</h1>

    @if(session('success'))
        <div class="message" style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="message" style="color: red;">
            @foreach ($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('firebase.submit') }}">
        @csrf
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter email" required>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
