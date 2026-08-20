@props(['key'])

@session($key)
    <div class="alert bg-success text-white text-center">
        {{ session($key) }}
    </div>
@endsession
