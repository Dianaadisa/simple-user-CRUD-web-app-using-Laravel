<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @auth
    <p>congrats you are logged in.</p>
    <form action="/logout" method="post">
        @csrf
        <button>logout</button>
    </form>
    <div style="border: 3px solid black;">
        <h2>create a new post</h2>
        <form action="/create-post" method="post">
            @csrf
            <input type="text" name="title" placeholder="posttitle">
            <textarea name="body" placeholder="body content..."></textarea>
            <button>save post</button>
        </form>
         </div>
          <div style="border: 3px solid black;">
            <h2>All Posts</h2>
            @foreach($posts as $post)
            <div style="background-color:pink; padding: 10px; margin: 10px;">
                <h3>{{$post['title']}} by {{$post->user->name}}</h3>
                {{$post['body']}}
               <p><a href="/edit-post/{{$post->id}}">Edit</a></p>

                <form action="/delete-post/{{$post->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button>delete</button>
                </form>
                
            </div>
            @endforeach
            </div>

    @else
     <div style="border: 3px solid black;">
        <h2>register</h2>
       <form action="/register" method="post">

            @csrf
            <input name="name" type="text" placeholder="name">
            <input name="email" type="text" placeholder="email">
            <input name="password" type="password" placeholder="password">
            <button>register</button>
        </form>
    </div>
    <div style="border: 3px solid black;">
        <h2>login</h2>
       <form action="/login" method="post">

            @csrf
            <input name="loginname" type="text" placeholder="name">
            <input name="loginpassword" type="password" placeholder="password">
            <button>login</button>
        </form>
    </div>

    @endauth

   
</body>
</html>
