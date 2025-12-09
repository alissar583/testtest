<!-- resources/views/profile.blade.php -->

<h3>{{ $user->name }}'s Profile</h3>

@if ($user->document_path)
    <p>Uploaded Document:</p>

    @php
        $extension = pathinfo($user->document_path, PATHINFO_EXTENSION);
    @endphp

    @if (in_array($extension, ['jpg', 'jpeg', 'png']))
        <img src="{{ route('user.document') }}" width="300" class="rounded shadow">
    @else
        <a href="{{ route('user.document') }}" target="_blank" class="btn btn-primary">
            View Document (PDF)
        </a>
    @endif
@else
    <p>No document uploaded yet.</p>
@endif
