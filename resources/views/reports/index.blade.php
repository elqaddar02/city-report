<h1>All Reports</h1>

@if(session('success'))
    <div style="color: green; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif

@if(isset($reports) && $reports->count())
    @foreach($reports as $report)
        <div class="report" style="margin-bottom:18px;">
            <h2>{{ $report->title }}</h2>
            <p><strong>Type:</strong> {{ ucfirst($report->type) }}</p>
            <p>{{ $report->description }}</p>
            <p><strong>Location:</strong> {{ $report->latitude }}, {{ $report->longitude }}</p>
            @if(!empty($report->photo))
                <p><img src="{{ asset('storage/' . $report->photo) }}" alt="report photo" style="max-width:300px; height:auto;"></p>
            @endif
            <p>
                <a href="{{ route('reports.show', $report) }}">View</a> |
                <a href="{{ route('reports.edit', $report) }}">Edit</a> |
                <form action="{{ route('reports.destroy', $report) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this report?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:none;border:none;color:#007bff;padding:0;cursor:pointer;">Delete</button>
                </form>
            </p>
        </div>
        <hr>
    @endforeach
@else
    <p>No reports yet.</p>
@endif

<p><a href="{{ route('reports.create') }}">Submit another report</a></p>
