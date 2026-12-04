@props(['icon', 'href', 'active' => false, 'label', 'badge' => null, 'target' => null])

<a href="{{ $href }}" @if($target) target="{{ $target }}" @endif @if($target === '_blank') rel="noopener" @endif
   class="adm-item {{ $active ? 'is-active' : '' }}" @if($active) aria-current="page" @endif>
    <span class="adm-item__icon"><i class="{{ $icon }}"></i></span>
    <span class="adm-item__label">{{ $label }}</span>
    @if($badge && $badge > 0)
        <span class="adm-item__badge">{{ $badge > 99 ? '99+' : $badge }}</span>
    @elseif($target === '_blank')
        <i class="fi fi-rs-arrow-up-right adm-item__ext"></i>
    @endif
</a>
