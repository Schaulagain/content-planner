{{-- Pick what a clip shows. Binds to the component's $kind. --}}
<fieldset class="rounded-2xl border border-line/70 bg-card px-4 py-3">
    <legend class="sr-only">Kind</legend>
    <span class="text-xs text-muted" aria-hidden="true">Kind</span>
    <div class="mt-1.5 flex gap-1.5">
        @foreach (\App\Enums\Kind::cases() as $kind)
            <label class="press flex-1 cursor-pointer">
                <input type="radio" wire:model="kind" value="{{ $kind->value }}" class="peer sr-only">
                <span class="grid h-9 place-items-center rounded-xl bg-band text-sm text-muted peer-checked:bg-ink peer-checked:text-page peer-focus-visible:ring-2 peer-focus-visible:ring-ink/40">{{ $kind->label() }}</span>
            </label>
        @endforeach
    </div>
</fieldset>
@error('kind') <p class="px-1 text-xs text-bad">{{ $message }}</p> @enderror
