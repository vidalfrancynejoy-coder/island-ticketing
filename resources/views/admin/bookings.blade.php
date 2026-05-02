<h2>All Bookings</h2>

@foreach($bookings as $booking)
    <p>
        {{ $booking->full_name }} |
        {{ $booking->boat_id }} |

        <form method="POST" action="/admin/booking/{{ $booking->id }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </p>
@endforeach