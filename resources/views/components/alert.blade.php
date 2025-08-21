@if (session()->has('success'))
    <div class="suscess" role="alert" >
        {{ session('success') }}
    </div>
@endif

@if (session()->has('error'))
    <div class="error" role="alert" >
        {{ session('error') }}
    </div>
@endif

@if ($errors->any) 
    <ul>
        @foreach ($errors->all() as $error)
        <li class="text-red-500">{{ $error }}</li>
        @endforeach
    </ul>
@endif