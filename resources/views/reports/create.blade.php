<h1>Report a Problem</h1>

<form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
    @csrf

    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Type:</label><br>
    <select name="type" required>
        <option value="pothole">Pothole</option>
        <option value="streetlight">Streetlight</option>
        <option value="trash">Trash</option>
    </select><br><br>

    <label>Latitude:</label><br>
    <input type="text" name="latitude" placeholder="ex: 34.0531" required><br><br>

    <label>Longitude:</label><br>
    <input type="text" name="longitude" placeholder="ex: -6.7985" required><br><br>

    <label>Photo:</label><br>
    <input type="file" name="photo" accept="image/*"><br><br>

    <button type="submit">Submit</button>
</form>

<p><a href="{{ route('reports.index') }}">View all reports</a></p>

@if(session('success'))
    <div style="color: green; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif