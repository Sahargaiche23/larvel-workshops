<h1>Add Products Page {{ $id }} </h1>
<p>Variable: {{ $var }}</p>
@if ($var == "20")

    var=20

@elseif ($var > "20")

    var>20

@else

impossible
    
@endif