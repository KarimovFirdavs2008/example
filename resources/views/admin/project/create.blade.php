<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>


<select class="select-all" multiple="multiple" name="state" >
    <option value="AL">Alabama</option>
    <option value="WY">Wyoming</option>
    <option value="AL">Alabama</option>
    <option value="WY">Wyoming</option>
    <option value="AL">Alabama</option>
</select>

<script src="assets/public/css/select2.min.css"></script>
<script src="assets/public/js/select2.min.js"></script>


<form action="{{route('project.index')}}" method="post">
    @csrf
    <label>Title</label><br>
    <input type="text" name="title"><br>
    <label>Description</label><br>
    <input type="text" name="description"><br>
    <label>Git Link</label><br>
    <input type="text" name="git_link"><br>
    <label>Image</label><br>
    <input type="file" name="image"><br>
    <label>Tags</label><br>
    <input type="text" name="tags"><br>
    <label>Stack</label><br>
    <input type="text" name="stack"><br>
    <label>Demo URL</label><br>
    <input type="text" name="demo_url"><br>
    <label>User ID</label><br>
    <input type="text" name="user_id"><br>
    <label>Status ID</label><br>
    <input type="text" name="status_id"><br>
    <label>Category ID</label><br>
    <input type="text" name="category_id"><br>
    <input type="submit" value="save">
</form>
</body>

</html>
