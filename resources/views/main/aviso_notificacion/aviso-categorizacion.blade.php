<br /><br />
<h3>Tabla de criterios aplicados.</h3>
<table>
    <tr>
        <th style="border:1px solid #C0C0C0;padding:5px; background:#F0F0F0;">Criterio</th>
        <th style="border:1px solid #C0C0C0;padding:5px; background:#F0F0F0;">Valor ingresado</th>
        <th style="border:1px solid #C0C0C0;padding:5px; background:#F0F0F0;">Ponderación</th>
    </tr>
    <tbody>
        {!! str_replace(['<td>', '</td>'], ['<td style="border:1px solid #C0C0C0;padding:5px;">', '</td>'], $tabla[0]->Result); !!}
    </tbody>
</table>
