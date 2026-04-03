@foreach ($notifications as $note)
    <li>{{ $note->data['message'] }}</li>
@endforeach
