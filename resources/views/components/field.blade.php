@props(['name', 'label', 'type' => 'text', 'value' => null, 'step' => null])
<div>
    <x-input-label :for="$name" :value="$label" />
    <x-text-input :id="$name" :name="$name" :type="$type" :step="$step" class="block mt-1 w-full" :value="old($name, $value)" />
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
