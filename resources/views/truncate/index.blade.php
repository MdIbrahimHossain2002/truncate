
<div class="container mt-5">
    <h4>Truncate Table Data</h4>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('truncate.run') }}" class="mt-4">
        @csrf
        <div class="form-group">
            <label for="table">Select Table:</label>
            <select name="table" id="table" class="form-control" required>
                <option value="">-- Select Table --</option>
                @foreach($tables as $table)
                    <option value="{{ $table }}">{{ ucfirst($table) }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-danger mt-3"
            onclick="return confirm('Are you sure you want to delete all data from this table?')">
            Delete All Data
        </button>
    </form>
</div>

