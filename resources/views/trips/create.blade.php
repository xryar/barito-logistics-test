<form method="POST" action="{{ route('trips.store') }}">
    @csrf

    <select name="truck_id">
        @foreach ($trucks as $truck)
            <option value="{{ $truck->id }}">{{ $truck->plate_number }}</option>
        @endforeach
    </select>

    <select name="driver_id">
        @foreach ($drivers as $driver)
            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
        @endforeach
    </select>

    <input name="start_location" placeholder="Start Location">
    <input name="end_location" placeholder="End Location">
    <input name="distance" type="number" step="0.1" placeholder="Distance">
    <input name="trip_date" type="date">

    <button type="submit">Save</button>
</form>
