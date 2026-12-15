@if(session('success'))<div class="rounded-lg bg-green-50 p-4 text-green-800">{{ session('success') }}</div>@endif
@if($errors->any())<div class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
