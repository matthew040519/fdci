@if($contacts->count())
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Company</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->company }}</td>
                <td>{{ $contact->phone }}</td>
                <td>{{ $contact->email }}</td>
                <td>
                    <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form id="delete-form-{{ $contact->id }}" action="{{ route('contacts.delete', $contact->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this contact?');">
                                                         Delete
                                                        </button>
                                                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $contacts->links('pagination::bootstrap-5') }}

@else
<p class="text-muted text-center">No contacts found.</p>
@endif
