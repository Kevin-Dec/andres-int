<form id=""  class="form-horizontal" method="POST" novalidate>
    @csrf
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap" id="data-table">
            <thead>
            </thead>
            <tbody>
                @include('main.inicio.form')
            </tbody>
        </table>
    </div>
</form>