<?php
use App\Models\Tune;
use Illuminate\Support\Facades\Auth;

use function Livewire\Volt\{state, mount};

state(['tunes' => fn () => Auth::user()->tunes()->get()])
?>

<div>
@foreach ($tunes as $tune)
    <div>
        {{ $tune->name }}
    </div>
@endforeach
</div>