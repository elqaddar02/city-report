<h1>Edit Report</h1>

<form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Title:</label><br>
    <input type="text" name="title" value="{{ old('title', $report->title) }}" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required>{{ old('description', $report->description) }}</textarea><br><br>

    <label>Type:</label><br>
    <select name="type" required>
        <option value="pothole" {{ old('type', $report->type) == 'pothole' ? 'selected' : '' }}>Pothole</option>
        <option value="streetlight" {{ old('type', $report->type) == 'streetlight' ? 'selected' : '' }}>Streetlight</option>
        <option value="trash" {{ old('type', $report->type) == 'trash' ? 'selected' : '' }}>Trash</option>
    </select><br><br>

    <label>Latitude:</label><br>
    <input type="text" name="latitude" value="{{ old('latitude', $report->latitude) }}" required><br><br>

    <label>Longitude:</label><br>
    <input type="text" name="longitude" value="{{ old('longitude', $report->longitude) }}" required><br><br>

    <label>Photo (leave blank to keep current):</label><br>
    <input type="file" name="photo" accept="image/*"><br>
    @if(!empty($report->photo))
        <p>Current: <img src="{{ asset('storage/' . $report->photo) }}" alt="current photo" style="max-width:200px; height:auto;"></p>
    @endif
    <br>

    <button type="submit">Update</button>
</form>

<p><a href="{{ route('reports.show', $report) }}">Back to report</a></p>
