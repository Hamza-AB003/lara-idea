<x-layout>
    <x-form title="Edit your account" description="Need to make a change?">
        <form action="{{ route('profile.update') }} " method="POST" class="mt-10 space-y-4">
            @csrf
            @method('PATCH')

            <x-form.field name="name" label="Name" :value="$user->name" />
            <x-form.field name="email" label="Email" type="email" :value="$user->email"/>
            <x-form.field name="password" label="Password" type="password" />

            <button type="submit" class="btn mt-2 h-10 w-full" data-test="update-profile-button">Update account</button>
        </form>
    </x-form>
</x-layout>
