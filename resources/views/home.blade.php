<h1>Welcome to the Home Page</h1>

<p>
    Olá, {{$name}}
</p>

<p>
    Seus habitos são:
</p>
<ul>
    @foreach ($habits as $item)
        <li>
            {{$item}}
        </li>
    @endforeach
</ul>

@auth
    <p>Você  está logado!</p>
@endauth

@guest
    Você não está logado
@endguest