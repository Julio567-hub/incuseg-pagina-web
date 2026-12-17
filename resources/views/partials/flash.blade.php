@if (session('status'))
    <div class="alert alert-ok"><x-icon name="check" /> {{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-error"><x-icon name="alert" /> Revise los campos marcados.</div>
@endif
