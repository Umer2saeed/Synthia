{{--
| On/off switch for the Settings page.
| The hidden "0" input guarantees a value is always sent, even when the switch is off.
--}}
@props(['name', 'label', 'description' => null, 'checked' => false, 'danger' => false])

<div class="flex items-start justify-between gap-4">
    <div class="flex-1">
        <label for="{{ $name }}" class="text-sm font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
            {{ $label }}
        </label>
        @if($description)
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 leading-relaxed">{{ $description }}</p>
        @endif
    </div>

    <label class="relative inline-flex items-center cursor-pointer shrink-0 pt-0.5">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" id="{{ $name }}" name="{{ $name }}" value="1" class="sr-only peer"
            @checked(old($name, $checked))>
        <span class="relative block w-11 h-6 rounded-full bg-gray-200 dark:bg-gray-700 transition-colors
                     peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-400
                     {{ $danger ? 'peer-checked:bg-red-500' : 'peer-checked:bg-indigo-600' }}
                     after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5
                     after:bg-white after:rounded-full after:shadow after:transition-transform
                     peer-checked:after:translate-x-5"></span>
    </label>
</div>
