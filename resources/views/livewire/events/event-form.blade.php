<div>
<x-page-header :title="$event !== null ? 'Edit event' : 'Create event'"
               :breadcrumbs="['Content' => null, 'Events' => route('events'), ($event !== null ? $event->title : 'Create') => null]" />

<form wire:submit="save" class="max-w-3xl space-y-6 rounded-2xl border border-dashed border-yellow-300 bg-white p-6 shadow-sm sm:p-8">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700">Title</label>
            <input id="title" type="text" wire:model="title" required
                   class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500" />
            @error('title') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700">Slug</label>
            <p class="mb-1.5 text-xs text-gray-400">Lowercase letters, numbers and dashes. Leave blank to build it from the title. The website asks for this event at <code class="rounded bg-gray-100 px-1.5 py-0.5 text-gray-600">/api/events/{{ $slug ?: 'auto-generated-from-title' }}</code></p>
            <input id="slug" type="text" wire:model="slug" placeholder="{{ $event?->slug ?? 'community-launch-meetup' }}"
                   class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 font-mono text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500" />
            @error('slug') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" wire:model="description" rows="5"
                      class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500"></textarea>
            @error('description') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="location" class="mb-1.5 block text-sm font-medium text-gray-700">Location</label>
            <input id="location" type="text" wire:model="location"
                   class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500" />
            @error('location') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">Status</label>
            <select id="status" wire:model="status"
                    class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                @foreach (\App\Enums\PublicationStatus::cases() as $case)
                    <option value="{{ $case->value }}">{{ $case->label() }}</option>
                @endforeach
            </select>
            @error('status') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="starts_at" class="mb-1.5 block text-sm font-medium text-gray-700">Starts</label>
            <input id="starts_at" type="datetime-local" wire:model="startsAt"
                   class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500" />
            @error('startsAt') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="ends_at" class="mb-1.5 block text-sm font-medium text-gray-700">Ends</label>
            <input id="ends_at" type="datetime-local" wire:model="endsAt"
                   class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500" />
            @error('endsAt') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="link" class="mb-1.5 block text-sm font-medium text-gray-700">Registration / application link <span class="font-normal text-gray-400">(optional)</span></label>
            <input id="link" type="url" wire:model="link" placeholder="https://…"
                   class="w-full rounded-lg border border-yellow-200 bg-yellow-50 px-3.5 py-2.5 text-sm text-navy-800 placeholder:text-gray-400 focus:border-gold-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-gold-500" />
            @error('link') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="sm:col-span-2">
            <span class="mb-1.5 block text-sm font-medium text-gray-700">Cover image</span>
            @if ($imageUpload?->isPreviewable())
                <div class="relative w-full max-w-md">
                    <img src="{{ $imageUpload->temporaryUrl() }}" alt="Cover preview" class="h-44 w-full rounded-xl object-cover ring-1 ring-yellow-200" />
                    <button type="button" wire:click="$set('imageUpload', null)"
                            class="absolute right-2 top-2 rounded-lg bg-navy-900/70 px-2.5 py-1 text-xs font-medium text-white hover:bg-navy-900">Replace</button>
                </div>
            @elseif ($event !== null && $event->image && ! $removeImage)
                <div class="w-full max-w-md">
                    <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }} cover" class="h-44 w-full rounded-xl object-cover ring-1 ring-yellow-200" />
                    <label class="mt-2 flex items-center gap-2 text-sm text-gray-500">
                        <input type="checkbox" wire:model="removeImage" class="rounded border-yellow-300" />
                        Remove current image
                    </label>
                </div>
            @else
                <x-image-upload model="imageUpload" />
            @endif
            @error('imageUpload') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="flex items-center justify-between border-t border-dashed border-yellow-300 pt-5">
        <a href="{{ route('events') }}" wire:navigate class="text-sm font-medium text-gray-500 hover:text-gray-800">Cancel</a>
        <div class="flex items-center gap-2">
            @if ($event !== null)
                <button type="button" wire:click="delete" wire:confirm="Delete this event?"
                        wire:loading.attr="disabled" wire:target="delete"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50 disabled:cursor-wait disabled:opacity-60">
                    <x-icon name="trash" wire:loading.remove wire:target="delete" class="text-[16px]" />
                    <x-icon name="progress_activity" wire:loading wire:target="delete" style="display: none" class="text-[16px]! animate-spin" />
                    <span wire:loading.remove wire:target="delete">Delete</span>
                    <span wire:loading wire:target="delete" style="display: none">Deleting…</span>
                </button>
            @endif
            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                    class="inline-flex items-center gap-2 rounded-lg bg-gold-500 px-5 py-2 text-sm font-semibold text-navy-900 shadow-sm transition hover:bg-gold-600 hover:text-white disabled:cursor-wait disabled:opacity-70">
                <x-icon name="progress_activity" wire:loading wire:target="save" style="display: none" class="text-[16px]! animate-spin" />
                <span wire:loading.remove wire:target="save">{{ $event !== null ? 'Save changes' : 'Create event' }}</span>
                <span wire:loading wire:target="save" style="display: none">Saving…</span>
            </button>
        </div>
    </div>
</form>
</div>
