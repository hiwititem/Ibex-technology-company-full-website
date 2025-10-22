<form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Description:</label>
    <textarea name="description" required></textarea>

    <label>Image:</label>
    <input type="file" name="image" required>

    <label>Category:</label>
    <select name="category">
        <option value="technology">Technology</option>
        <option value="SaSS">SaSS</option>
        <option value="Visits">Visits</option>
        <option value="PR">PR</option>
    </select>

    <button type="submit">Save</button>
</form>
