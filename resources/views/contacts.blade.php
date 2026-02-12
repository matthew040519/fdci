@extends('app.layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card mt-5">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Contacts</h4>
                </div>
                <div class="card-body">
                    @if($contacts->isEmpty())
                        <p class="text-muted">No contacts found.</p>
                    @else
                        <input type="search" id="search" name="search" class="form-control mb-3" placeholder="Search contacts...">
                        <div id="loading" class="text-center mb-2" style="display:none;">
                            <div class="spinner-border text-primary"></div>
                        </div>

                        <div id="contact-data">
                            @include('partials.contacts')
                        </div>
                    @endif
                    <a href="{{ route('contacts.add') }}" class="btn btn-success mt-3">Add New Contact</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {

    let debounceTimer;

    function fetchContacts(page = 1, search = '') {

        $('#loading').show();

        $.ajax({
            url: "{{ route('contacts.search') }}?page=" + page,
            type: "GET",
            data: { search: search },
            success: function(data) {
                $('#contact-data').html(data);
                $('#loading').hide();
            }
        });
    }

    // 🔹 Debounce Search (300ms)
    $('#search').on('keyup', function() {

        clearTimeout(debounceTimer);

        let search = $(this).val();

        debounceTimer = setTimeout(function() {
            fetchContacts(1, search);
        }, 300);

    });

    // 🔹 AJAX Pagination
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();

        let page = $(this).attr('href').split('page=')[1];
        let search = $('#search').val();

        fetchContacts(page, search);
    });

});
</script>

@endsection