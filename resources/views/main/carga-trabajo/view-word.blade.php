
        <table>
            <thead>
                <th style="font-size: 10px;">PRDX2</th>
                <th style="font-size: 10px;">GRUPO TÉCNICO</th>
                <th style="font-size: 10px;">TÉCNICO</th>
                <th style="font-size: 10px;">DGA/NFA</th>
                <th style="font-size: 10px;">NOMBRE DEL PROYECTO</th>
                <th style="font-size: 10px;">TITULAR</th>
                <th style="font-size: 10px;">CATEGORIZACIÓN</th>
            </thead>
            <tbody>

                @foreach ($Info as $item)
                    <tr>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->PRDX2}} </td>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->GRUPO_TECNICO}} </td>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->TECNICO}} </td>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->IDENTIFICADOR}} </td>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->PROYECTO}} </td>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->TITULAR}} </td>
                        <td class="text-wrap" style="width: 60px; font-size: 10px;"> {{$item->CATEGORIA}} </td>
                    </tr>

                @endforeach


            </tbody>
        </table>
