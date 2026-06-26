@if ($activeDiscountCode)
    <div class="discount-banner text-center">
        <span>
             Folosește codul <strong>{{ $activeDiscountCode->code }}</strong> 
            pentru {{ $activeDiscountCode->value }}{{ $activeDiscountCode->type === 'percent' ? '%' : ' lei' }} reducere!
        </span>
    </div>
@endif
