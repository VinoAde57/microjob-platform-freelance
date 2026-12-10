@props(['id', 'name', 'label', 'autocomplete' => 'current-password', 'hint' => null])

<div>
    <label for="{{ $id }}" class="text-sm font-semibold text-[#142C4E]">{{ $label }}</label>
    <div class="relative mt-2">
        <input id="{{ $id }}" name="{{ $name }}" type="password" autocomplete="{{ $autocomplete }}" required
               class="block min-h-[48px] w-full rounded-[10px] border bg-white py-2 pl-4 pr-12 text-base text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6] {{ $errors->has($name) ? 'border-red-500' : 'border-[#E2E8F0]' }}"
               @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
        <button type="button" aria-label="Tampilkan kata sandi" aria-pressed="false"
                onclick="var i=document.getElementById('{{ $id }}');var s=i.type==='password';i.type=s?'text':'password';this.setAttribute('aria-pressed',s);this.setAttribute('aria-label',s?'Sembunyikan kata sandi':'Tampilkan kata sandi');this.querySelector('.eye').classList.toggle('hidden',s);this.querySelector('.eye-off').classList.toggle('hidden',!s)"
                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-[10px] text-[#64748B] transition-colors hover:text-[#142C4E] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
            <svg class="eye h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="eye-off hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
        </button>
    </div>
    @error($name)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @else
        @if ($hint)
            <p class="mt-1 text-xs text-[#64748B]">{{ $hint }}</p>
        @endif
    @enderror
</div>
