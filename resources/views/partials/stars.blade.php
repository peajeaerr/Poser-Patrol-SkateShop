@php $v = max(0, min(5, (float) ($value ?? 0))); @endphp
<span class="stars text-[13px]" title="{{ number_format($v, 1) }} dari 5">&#9733;&#9733;&#9733;&#9733;&#9733;<span style="width: {{ $v / 5 * 100 }}%">&#9733;&#9733;&#9733;&#9733;&#9733;</span></span>
