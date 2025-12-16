
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="widtd=device-widtd, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<table border="10">
    <tr>
        <td>#</td>
        <td>Title</td>
        <td>Description</td>
        <td>Git  Link</td>
        <td>Image</td>
        <td>Tags</td>
        <td>Stack</td>
        <td>User</td>
        <td>Status</td>
        <td>Category</td>
        <td>Demo URL</td>
        <td>Show</td>
        <td>Edit</td>
        <td>Delete</td>
    </tr>
    @foreach($projects as $project)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>{{$project->title}}</td>
        <td>{{$project->Description}}</td>
        <td>{{$project->git_link}}</td>
        <td>{{$project->image}}</td>
        <td>{{ is_array($project->tags) ? implode(', ', $project->tags) : $project->tags }}</td>
        <td>{{ is_array($project->stack) ? implode(', ', $project->stack) : $project->stack }}</td>
        <td>{{$project->user_id}}</td>
        <td>{{$project->status_id}}</td>
        <td>{{$project->category_id}}</td>
        <td>{{$project->demo_url}}</td>
        <td><a href="{{route('project.show',$project)}}">Show</a> </td>
        <td><a href="{{route('project.edit',$project)}}">Edit</a></td>
        <td>
            <form action="{{route('project.destroy',$project)}}" method="post">
                @csrf
                @method('delete')
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    @endforeach
</table>
</body>
</html>

