<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Edit Post</title>
	</head>
	<body>
		<h1>Edit Post</h1>

		<div>
			<form action="{{ route('posts.update', $post->id) }}" method="POST">
				@csrf @method('PUT')
				<div>
					<label for="title">Title</label><br />
					<input type="text" name="title" id="title" value="{{ old('title',$post->title )}}" /><br />
					@error('title')
					<span>
						{{ $message }}
					</span>
					@enderror
				</div>

				<div>
					<label for="description">Description</label><br />
					<textarea name="description" id="description">{{ old("description",$post->description ) }}</textarea
					><br />
					@error('description')
					<span>
						{{ $message }}
					</span>
					@enderror
				</div>

				<div>
					<button type="submit" name="btn-create">Save</button>
				</div>
			</form>
		</div>
	</body>
</html>
