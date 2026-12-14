@if ($errors->any())
    <div class="alert alert-error" id="form-errors">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
