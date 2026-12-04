{{-- Alta y edición de metas con foto: arriba se ve en vivo cómo quedará la portada --}}
@php
    $editing = isset($goal);
    $state = [
        'name' => old('name', $goal['name'] ?? ''),
        'target' => (string) old('target_amount', $goal['target_amount'] ?? ''),
        // Si la validación falla, el navegador no conserva el archivo elegido: se muestra la foto guardada
        'preview' => old('remove_image') ? null : ($goal['image_url'] ?? null),
    ];
@endphp
<form method="POST" action="{{ $editing ? route('goals.update', $goal['id']) : route('goals.store') }}" enctype="multipart/form-data"
      x-data="goalForm({{ Js::from($state) }})" x-on:submit="submitting = true" class="space-y-6">
    @csrf
    @if ($editing)
        @method('PUT')
        <input type="hidden" name="remove_image" :value="removeImage ? 1 : 0" value="0">
    @endif

    {{-- Portada: zona para soltar o elegir la foto, con vista previa en vivo --}}
    <div>
        <div role="button" tabindex="0"
             x-on:click="$refs.file.click()" x-on:keydown.enter.prevent="$refs.file.click()" x-on:keydown.space.prevent="$refs.file.click()"
             x-on:dragover.prevent="dragging = true" x-on:dragleave="dragging = false" x-on:drop.prevent="drop($event)"
             class="group relative cursor-pointer overflow-hidden rounded-3xl border-2 border-dashed transition"
             :class="dragging ? 'border-orange-400 bg-orange-500/10' : (preview ? 'border-transparent' : 'border-white/15 hover:border-orange-400/60')">
            <div x-show="preview" x-cloak class="keep-dark relative h-64 overflow-hidden sm:h-72">
                <img :src="preview" alt="" class="absolute inset-0 size-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
                <span class="absolute top-3 right-3 flex items-center gap-1.5 rounded-full bg-black/50 px-3 py-1.5 text-xs font-medium text-white opacity-0 backdrop-blur transition group-hover:opacity-100">
                    <x-icon name="refresh-cw" :size="14" /> Cambiar foto
                </span>
                <h2 class="absolute right-5 bottom-4 left-5 truncate text-3xl font-extrabold tracking-tight text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.6)] sm:text-4xl"
                    x-text="name || 'Tu meta'"></h2>
            </div>
            <div x-show="!preview" class="grid h-64 place-items-center p-6 text-center sm:h-72">
                <div>
                    <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-orange-500/15 text-orange-300"><x-icon name="image-plus" :size="26" /></span>
                    <p class="mt-3 font-semibold">Sube una foto de lo que quieres ahorrar</p>
                    <p class="mt-1 text-sm text-white/50">Arrástrala aquí o haz clic · JPG, PNG o WebP hasta 5 MB</p>
                </div>
            </div>
        </div>
        <input x-ref="file" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="hidden" x-on:change="pick($event.target.files[0])">
        <button x-show="preview" x-cloak type="button" x-on:click="clear()" class="mt-2 inline-flex items-center gap-1.5 text-xs text-white/50 hover:text-rose-300">
            <x-icon name="trash-2" :size="14" /> Quitar foto
        </button>
        <x-field-error name="image" />
    </div>

    <div>
        <label for="name" class="mb-1.5 block text-sm text-white/70">¿Para qué estás ahorrando?</label>
        <input id="name" name="name" maxlength="80" placeholder="Ej. Suzuki GSX-S750" value="{{ $state['name'] }}" x-model="name" class="fin-input text-lg font-semibold">
        <x-field-error name="name" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="target_amount" class="mb-1.5 block text-sm text-white/70">Monto objetivo</label>
            <input id="target_amount" name="target_amount" type="number" inputmode="decimal" min="1" step="0.01" placeholder="0.00"
                   value="{{ $state['target'] }}" x-model="target" class="fin-input text-lg font-semibold">
            <p x-show="targetLabel" x-cloak class="mt-1 text-xs text-white/40" x-text="targetLabel"></p>
            <x-field-error name="target_amount" />
        </div>
        <div>
            <label for="deadline" class="mb-1.5 block text-sm text-white/70">Fecha límite</label>
            <input id="deadline" name="deadline" type="date" @unless ($editing) min="{{ now()->toDateString() }}" @endunless
                   value="{{ old('deadline', $goal['deadline'] ?? '') }}" class="fin-input">
            <x-field-error name="deadline" />
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ $editing ? route('goals.show', $goal['id']) : route('goals.index') }}" class="btn-ghost">Cancelar</a>
        <button type="submit" class="btn-primary on-accent" :disabled="submitting">
            <x-icon name="loader-circle" :size="16" class="animate-spin" x-show="submitting" x-cloak />
            <span x-text="submitting ? 'Guardando…' : @js($editing ? 'Guardar cambios' : 'Crear meta')">{{ $editing ? 'Guardar cambios' : 'Crear meta' }}</span>
        </button>
    </div>
</form>
