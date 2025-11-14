<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Home Page</title>
	</head>
	<body>
		<h1>Home Page</h1>

		<div>
			<a href="{{ route('posts.create') }}">Create new post</a>
		</div>

		@foreach($posts as $post)
		<div>
			<h2>{{$post->title}}</h2>
			<p>{{$post->description}}</p>
		</div>

		<div>
			<a href="{{ route('posts.edit',$post->id) }}">Edit</a>
			<form action="{{ route('posts.destroy', $post->id) }}" method="POST">
				@csrf @method('DELETE')
				<button type="submit" onclick="return confirm('Are you sure you want to delete this post?')" name="btn-delete">Delete</button>
			</form>
		</div>

		@endforeach
	</body>
</html>
