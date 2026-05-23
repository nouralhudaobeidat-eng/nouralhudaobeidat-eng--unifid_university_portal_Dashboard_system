<?php
use App\Models\UserSetting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Appearance Settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Customize your visual experience with themes and accessibility options')">
        <form wire:submit="saveAppearance" class="space-y-8">
            <!-- Dark Mode Toggle -->
            <div class="space-y-4 p-4 rounded-xl bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/30 border border-indigo-100 dark:border-indigo-900">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                            <flux:icon.moon class="w-5 h-5 text-indigo-600 dark:text-indigo-400" />
                        </div>
                        <div>
                            <flux:heading level="3" size="sm">{{ __('Dark Mode') }}</flux:heading>
                            <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">{{ __('Toggle dark theme for better visibility in low light') }}</flux:text>
                        </div>
                    </div>
                    <flux:switch
                        wire:model="dark_mode"
                        wire:change="toggleDarkMode"
                        :label="__('Dark Mode')"
                        aria-label="{{ __('Toggle dark mode') }}"
                    />
                </div>

                <!-- System Preference Detection -->
                <div class="flex items-center justify-between pt-3 border-t border-indigo-100 dark:border-indigo-900">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center">
                            <flux:icon.computer-desktop class="w-5 h-5 text-purple-600 dark:text-purple-400" />
                        </div>
                        <div>
                            <flux:heading level="3" size="sm">{{ __('System Preference') }}</flux:heading>
                            <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">{{ __('Automatically follow system dark mode setting') }}</flux:text>
                        </div>
                    </div>
                    <flux:switch
                        wire:model="system_theme_detection"
                        :label="__('System Preference Detection')"
                        aria-label="{{ __('Toggle system preference detection') }}"
                    />
                </div>
            </div>

            <!-- Theme Selection -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Theme') }}</flux:heading>
                <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                    <flux:radio value="light" icon="sun">{{ __('Light') }}</flux:radio>
                    <flux:radio value="dark" icon="moon">{{ __('Dark') }}</flux:radio>
                    <flux:radio value="system" icon="computer-desktop">{{ __('System') }}</flux:radio>
                </flux:radio.group>
            </div>

            <!-- Accent Color Selection -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Accent Color') }}</flux:heading>
                <div class="flex flex-wrap gap-3">
                    @foreach($this->getAccentColors() as $name => $hex)
                        <button
                            type="button"
                            wire:click="$set('accent_color', '{{ $name }}')"
                            class="w-8 h-8 rounded-full border-2 transition-all duration-200 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-offset-2"
                            :class="($wire.accent_color === '{{ $name }}') ? 'border-stone-900 dark:border-white ring-2 ring-offset-2' : 'border-transparent'"
                            style="background-color: {{ $hex }};"
                            title="{{ ucfirst($name) }}"
                            aria-label="{{ __('Select accent color: ') . ucfirst($name) }}"
                        >
                            @if($accent_color === $name)
                                <flux:icon.check class="w-4 h-4 mx-auto text-white drop-shadow-md" />
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Light Theme Gradient -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Light Theme Background') }}</flux:heading>
                <div class="flex flex-wrap gap-2">
                    @foreach($this->getGradients() as $key => $colors)
                        <button
                            type="button"
                            wire:click="$set('light_gradient', '{{ $key }}')"
                            class="w-10 h-10 rounded-lg border-2 transition-all duration-200 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-offset-2"
                            :class="($wire.light_gradient === '{{ $key }}') ? 'border-stone-900 dark:border-white ring-2 ring-offset-2' : 'border-stone-200'"
                            style="background: linear-gradient(135deg, {{ $colors[1] }} 0%, {{ $colors[2] }} 100%)"
                            title="{{ ucfirst($key) }}"
                            aria-label="{{ __('Select light gradient: ') . ucfirst($key) }}"
                        >
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Dark Theme Gradient -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Dark Theme Background') }}</flux:heading>
                <div class="flex flex-wrap gap-2">
                    @foreach($this->getDarkGradients() as $key => $colors)
                        <button
                            type="button"
                            wire:click="$set('dark_gradient', '{{ $key }}')"
                            class="w-10 h-10 rounded-lg border-2 transition-all duration-200 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-offset-2"
                            :class="($wire.dark_gradient === '{{ $key }}') ? 'border-stone-900 dark:border-white ring-2 ring-offset-2' : 'border-stone-700'"
                            style="background: linear-gradient(135deg, {{ $colors[1] }} 0%, {{ $colors[2] }} 100%)"
                            title="{{ ucfirst($key) }}"
                            aria-label="{{ __('Select dark gradient: ') . ucfirst($key) }}"
                        >
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Language Selection -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Language') }}</flux:heading>
                <flux:select wire:model="locale" class="w-full">
                    <flux:select.option value="en">English</flux:select.option>
                    <flux:select.option value="ar">العربية (Arabic)</flux:select.option>
                </flux:select>
            </div>

            <!-- Notification Settings -->
            <div class="space-y-4 p-4 rounded-xl bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-950/30 dark:to-cyan-950/30 border border-blue-100 dark:border-blue-900">
                <flux:heading level="3" size="sm">{{ __('Notification Settings') }}</flux:heading>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                            <flux:icon.bell class="w-5 h-5 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div>
                            <flux:heading level="4" size="sm">{{ __('Notification Sounds') }}</flux:heading>
                            <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">{{ __('Play a sound when you receive a new notification') }}</flux:text>
                        </div>
                    </div>
                    <flux:switch
                        wire:model="notification_sound"
                        :label="__('Notification Sounds')"
                        aria-label="{{ __('Toggle notification sounds') }}"
                    />
                </div>
            </div>

            <!-- Accessibility Options -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Accessibility') }}</flux:heading>

                <div class="space-y-3">
                    <flux:switch wire:model="high_contrast" :label="__('High Contrast Mode')" description="{{ __('Increase contrast for better visibility') }}" />

                    <flux:switch wire:model="large_text" :label="__('Large Text')" description="{{ __('Increase default text size') }}" />

                    <flux:switch wire:model="dyslexia_font" :label="__('Dyslexia-Friendly Font')" description="{{ __('Use OpenDyslexic font for easier reading') }}" />

                    <flux:switch wire:model="reduced_motion" :label="__('Reduced Motion')" description="{{ __('Minimize animations and transitions') }}" />

                    <flux:switch wire:model="grayscale" :label="__('Grayscale Mode')" description="{{ __('Remove colors for simpler visual experience') }}" />

                    <flux:switch wire:model="strong_focus_outline" :label="__('Strong Focus Outline')" description="{{ __('Enhanced focus indicators for keyboard navigation') }}" />
                </div>
            </div>

            <!-- Font Settings -->
            <div class="space-y-4">
                <flux:heading level="3" size="sm">{{ __('Font Settings') }}</flux:heading>

                <flux:select wire:model="font_face" :label="__('Font Family')" class="w-full">
                    <flux:select.option value="sans-serif">{{ __('Sans Serif (Default)') }}</flux:select.option>
                    <flux:select.option value="serif">{{ __('Serif') }}</flux:select.option>
                    <flux:select.option value="monospace">{{ __('Monospace') }}</flux:select.option>
                    <flux:select.option value="dyslexic">{{ __('Dyslexic (OpenDyslexic)') }}</flux:select.option>
                </flux:select>

                <flux:select wire:model="font_size" :label="__('Font Size')" class="w-full">
                    <flux:select.option value="12">{{ __('Small (12px)') }}</flux:select.option>
                    <flux:select.option value="14">{{ __('Medium (14px)') }}</flux:select.option>
                    <flux:select.option value="16">{{ __('Normal (16px)') }}</flux:select.option>
                    <flux:select.option value="18">{{ __('Large (18px)') }}</flux:select.option>
                    <flux:select.option value="20">{{ __('Extra Large (20px)') }}</flux:select.option>
                    <flux:select.option value="24">{{ __('Huge (24px)') }}</flux:select.option>
                </flux:select>

                <flux:select wire:model="line_spacing" :label="__('Line Spacing')" class="w-full">
                    <flux:select.option value="1.2">{{ __('Compact (1.2)') }}</flux:select.option>
                    <flux:select.option value="1.5">{{ __('Normal (1.5)') }}</flux:select.option>
                    <flux:select.option value="1.8">{{ __('Relaxed (1.8)') }}</flux:select.option>
                    <flux:select.option value="2.0">{{ __('Spacious (2.0)') }}</flux:select.option>
                </flux:select>
            </div>

            <!-- Save Button -->
            <div class="flex items-center gap-4 pt-4 border-t border-stone-200 dark:border-stone-700">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Save Appearance') }}
                </flux:button>

                <x-action-message class="me-3" on="appearance-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>
    </x-pages::settings.layout>
</section>