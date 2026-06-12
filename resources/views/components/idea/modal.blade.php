 @props(['idea' => new App\Models\Idea()])
 
 <x-modal name="{{ $idea->exists ? 'edit-idea' : 'create-idea' }}" title="{{ $idea->exists ? 'Edit idea' : 'New idea' }}">
            <form 
                x-data="{ 
                    status: @js(old('status', $idea->status->value)),
                    newLink: '',
                    links: @js(old('links', $idea->links ?? [])),
                    newStep: '',
                    steps: @js(old('steps', $idea->steps->map->only(['id', 'description', 'completed']))),
                    hasImage: false
                }" 
                method="POST" 
                action="{{ $idea->exists ? route('idea.update', $idea) : route('idea.store') }}"
                x-bind:enctype="hasImage ? 'multipart/form-data' : false">
                @csrf
                @if($idea->exists)
                    @method('PATCH')
                @endif

                <div class="space-y-6">

                    {{-- Title field --}}
                    <x-form.field label="Title" name="title" placeholder="Enter an idea for your title"
                        autofocus required :value="$idea->title"/>

                    {{-- Status selector - Alpine tracks the active status --}}
                    <div class="space-y-2">
                        <label for="status" class="label">Status</label>
                        <div class="flex gap-x-3">
                            @foreach (App\IdeaStatus::cases() as $status)
                                {{-- Each button updates the Alpine status variable --}}
                                <button type="button" @click="status = @js($status->value)"
                                    data-test="button-status-{{ $status->value }}" class="btn flex-1 h-10"
                                    :class="{ 'btn-outlined': status !== @js($status->value) }">
                                    {{ $status->label() }}
                                </button>
                            @endforeach

                            {{-- Hidden input submits the Alpine status value with the form --}}
                            <input type="hidden" name="status" :value="status" class="input">
                        </div>
                        <x-error name="status"/>
                    </div>

                    {{-- Description textarea --}}
                    <x-form.field label="Description" name="description" placeholder="Describe your idea..."
                        type="textarea" :value="$idea->description"/>

                    {{-- adding images --}}
                    <div class="space-y-2">
                        <label for="image" class="label">Featured image</label>
                        @if ($idea->image_path)
                        <div class="space-y-2">
                            <img src="{{ asset('storage/'. $idea->image_path) }}" alt="{{ $idea->title }}" class="w-full h-48 object-cover rounded-lg"> 
                            <button class="btn btn-outlined h-10 w-full" form="delete-image-form">Remove Image</button>
                        </div>
                            
                        @endif
                        <input type="file" name="image" accept="image/*" @change="hasImage = $event.target.files.length > 0">
                        <x-error name="image"/>
                    </div>

                    {{-- adding steps --}}
                    <div>
                        <fieldset class="space-y-3">
                            <legend class="label">Actionable Steps</legend>

                            {{-- Loop over the steps array and render an input for each one --}}
                            <template x-for="(step, index) in steps" :key="step.id">
                                <div class="flex gap-x-2 items-center">

                                    {{-- x-model binds this input to the current step in the array --}}
                                    {{-- name="steps[]" tells PHP to receive this as an array --}}  
                                    <input :name="`steps[${index}][description]`" x-model="step.description" class="input" readonly>
                                    <input type="hidden" :name="`steps[${index}][completed]`" :value="step.completed ? '1' : '0'" >

                                    {{-- Remove this step from the array by its index --}}
                                    {{-- splice(index, 1) removes 1 item at position index --}}
                                    <button 
                                        type="button" 
                                        @click="steps.splice(index, 1)"
                                        aria-label="Remove step"
                                        class="form-muted-icon">
                                        <x-icons.close />
                                    </button>
                                </div>
                            </template>

                            {{-- Input for typing a new step before adding it to the array --}}
                            <div class="flex gap-x-2 items-center">
                                <input  
                                {{-- bound to a temporary variable, not the array yet --}}
                                x-model="newStep"
                                data-test="new-step"
                                id="new-step" 
                                placeholder="What needs to be done?" 
                                class="input flex-1" 
                                spellcheck="false">

                                {{-- Add button: pushes newLink into the links array then clears the input 
                                     Disabled when the input is empty or only whitespace --}}
                                <button 
                                    class="form-muted-icon"
                                    data-test="submit-new-step-button"
                                    type="button" 
                                    @click="
                                        steps.push({id: Date.now(),description: newStep.trim(), completed: false});
                                        newStep='';
                                    "
                                    :disabled="newStep.trim().length === 0"
                                    aria-label="Add a new step">

                                    <x-icons.close class="rotate-45" />
                                </button>
                            </div>
                            </fieldset>
                    </div>

                    {{-- adding links --}}
                    <div>
                        <fieldset class="space-y-3">
                            <legend class="label">Links</legend>

                            {{-- Loop over the links array and render an input for each one --}}
                            <template x-for="(link, index) in links" :key="link">
                                <div class="flex gap-x-2 items-center">

                                    {{-- x-model binds this input to the current link in the array --}}
                                    {{-- name="links[]" tells PHP to receive this as an array --}}  
                                    <input name="links[]" x-model="link" class="input" readonly>

                                    {{-- Remove this link from the array by its index --}}
                                    {{-- splice(index, 1) removes 1 item at position index --}}
                                    <button 
                                        type="button" 
                                        @click="links.splice(index, 1)"
                                        aria-label="Remove link"
                                        class="form-muted-icon">
                                        <x-icons.close />
                                    </button>
                                </div>
                            </template>

                            {{-- Input for typing a new link before adding it to the array --}}
                            <div class="flex gap-x-2 items-center">
                                <input 
                                type="url" 
                                {{-- bound to a temporary variable, not the array yet --}}
                                x-model="newLink"
                                data-test="new-link"
                                id="new-link" 
                                placeholder="http://example.com" 
                                autocomplete="url"
                                class="input flex-1" 
                                spellcheck="false">

                                {{-- Add button: pushes newLink into the links array then clears the input 
                                     Disabled when the input is empty or only whitespace --}}
                                <button 
                                    class="form-muted-icon"
                                    data-test="submit-new-link-button"
                                    type="button" 
                                    @click="links.push(newLink.trim()); newLink='';"
                                    :disabled="newLink.trim().length === 0"
                                    aria-label="Add a new link">

                                    <x-icons.close class="rotate-45" />
                                </button>
                            </div>
                            </fieldset>
                    </div>

                    {{-- Form actions --}}
                    <div class="flex justify-end gap-x-5 ">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn" data-test="submit-button">{{ $idea->exists ? 'Update' : 'Create'}}</button>
                    </div>
                </div>
            </form>

            {{-- the delete image form --}}
            @if($idea->image_path)
                <form action="{{ route('idea.image.destroy', $idea) }}" method="POST" id="delete-image-form">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </x-modal>