 My Post:
    <table>
        <tr>
            <th>Id</th>
            <th>title</th>
            <th>content</th>
            <th>sfef</th>
            <th>create by user</th>
        </tr>
        @foreach ($posts as $post)
        <tr @if($loop->index % 2 ==0) style="color: red;" @else style="color: green;" @endif>
            <td>{{$post->id}}</td>
            <td>{{$post->title}}</td>
            <td>{{$post->content}}</td>
            <th>sfef</th>
            <td>{{$post->user->name}}</td>
        </tr>
        @endforeach