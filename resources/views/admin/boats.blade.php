<h2>Boat Monitoring</h2>

@foreach($boats as $boat)
    <p>
        {{ $boat->name }} |
        Capacity: {{ $boat->capacity }} |
        Booked: {{ $boat->booked }}
    </p>
@endforeach