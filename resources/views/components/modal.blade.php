<div class="modal modal-blur fade" id="modal-principal" tabindex="-1" role="dialog" aria-hidden="true">
    <div {{ $attributes->merge(['class' => 'modal-dialog modal-lg'.($m_style ?? '')]) }} role="document">
        <div class="modal-content">
            @if ($title ?? '' != '')
            <div class="modal-header">
                @if ($title != '')
                <h5 class="modal-title">{{$title}}</h5>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @endif
            <div class="modal-body">{{$mb_data ?? ''}}</div>
        </div>
    </div>
</div>
