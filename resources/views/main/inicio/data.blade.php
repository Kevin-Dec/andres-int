<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@foreach ($uniont as $dat)
    <tr>
        <td class="tdtamaño">
            <h3 class="font-weight-bold my-0 py-0" style="color: #048C8F" class="mt-2"> {{ $dat->PROYECTO }} </h3>
        </td>
        <td>
            <a class="nav-link pt-0 pb-0" href="#" onclick="openModal('{{ route('inicio.modal') }}', 'POST')"><h4 style="color: #DAA92E"> {{ $dat->N1 }} </h4></a>
        </td>
        <td>
            <a class="nav-link pt-0 pb-0" href="#" onclick="openModal('{{ route('inicio.modaln') }}', 'POST')"><h4 style="color: #DAA92E"> {{ $dat->N2 }} </h4></a>
        </td>
        <td>
            <a class="nav-link pt-0 pb-0" href="#" onclick="openModal('{{ route('inicio.modalc') }}', 'POST')"><h4 style="color: #DAA92E"> {{ $dat->N3 }} </h4></a>
        </td>
    </tr>
@endforeach
<x-modal>
  <x-slot name="title">Nuevo</x-slot>
  <x-slot name="mb_data">loading...</x-slot>
</x-modal>