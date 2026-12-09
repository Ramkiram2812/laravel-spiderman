<!DOCTYPE html>
<html>
<head>
    <title>Spider-Man Image</title>
</head>
<body>

    <h2>Upload Spider-Man Image</h2>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('spider.upload') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <input type="file" name="image" required>

        <button type="submit">Upload</button>
    </form>

    <hr>

    <h2>Uploaded Images</h2>

    @foreach($images as $image)
        <div>
            <h3>{{ $image->image_name }}</h3>

            <img src="{{ asset('storage/'.$image->image_path) }}"
                 width="300">
        </div>
    @endforeach

</body>
</html>