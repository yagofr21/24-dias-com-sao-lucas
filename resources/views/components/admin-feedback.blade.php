@if(session()->has('notice'))<p class="notice" role="status">{{ session('notice') }}</p>@endif
@if($errors->any())<div class="error-summary" role="alert"><p>Confira os campos indicados antes de continuar.</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
