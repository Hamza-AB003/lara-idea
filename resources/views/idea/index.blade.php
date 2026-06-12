<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class=" text-3xl font-bold ">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2">Capture your thoughts. Make a plan.</p>

            {{-- Card button that opens the create idea modal --}}
            {{-- Changed data-test to dusk so Dusk tests can find it with @create-idea-button --}}

            <x-card x-data @click="$dispatch('open-modal', 'create-idea')" is="button" type="button"
                data-test="create-idea-button" class="mt-10 cursor-pointer h-32 w-full text-left">
                <p>What's the idea?</p>
            </x-card>
        </header>

        {{-- Status filter buttons --}}
        <div>
            <a href="{{ route('idea.index') }}" class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}">
                All
            </a>
            @foreach ($statuses as $status)
                <a href="{{ route('idea.index', ['status' => $status->value]) }}"
                    class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }} ">
                    {{ $status->label() }}
                    <span class="text-xs pl-3">{{ $statusCounts->get($status->value, 0) }} </span>
                </a>
            @endforeach
        </div>

        {{-- Ideas grid --}}
        <div class="mt-10 text-muted-foreground">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-3">
                
                @forelse ($ideas as $idea)
                    <x-card href="{{ route('idea.show', $idea) }}">

                        @if ($idea->image_path)
                            <div class="mb-4 -mx-4 -mt-4 rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/'. $idea->image_path) }}" alt="{{ $idea->title }}" class="w-full h-48 object-cover"> 
                            </div>
                        @endif

                        <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                        <x-idea.status-label status="{{ $idea->status }}" class="mt-1">
                            {{ $idea->status->label() }}
                        </x-idea.status-label>
                        <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
                        <div class="mt-4">{{ $idea->created_at->diffForHumans() }} </div>
                    </x-card>
                @empty
                    <x-card>
                        <p>No ideas at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>
        {{-- Create idea modal --}}
       <x-idea.modal/>
    </div>
</x-layout>
