@props(['user', 'size' => ''])
<span class="av {{ $size }}">@if($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}">@else{{ $user->initials() }}@endif</span>
