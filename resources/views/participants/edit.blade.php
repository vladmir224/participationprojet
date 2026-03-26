<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le Participant') }} : {{ $participant->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('participants.update', $participant) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="name" :value="__('Nom complet')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $participant->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $participant->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="project_name" :value="__('Nom du Projet')" />
                            <x-text-input id="project_name" class="block mt-1 w-full" type="text" name="project_name" :value="old('project_name', $participant->project_name)" required />
                            <x-input-error :messages="$errors->get('project_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="category" :value="__('Catégorie')" />
                            <select id="category" name="category" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="Fintech" {{ $participant->category == 'Fintech' ? 'selected' : '' }}>Fintech</option>
                                <option value="E-commerce" {{ $participant->category == 'E-commerce' ? 'selected' : '' }}>E-commerce</option>
                                <option value="HealthTech" {{ $participant->category == 'HealthTech' ? 'selected' : '' }}>HealthTech</option>
                                <option value="Education" {{ $participant->category == 'Education' ? 'selected' : '' }}>Education</option>
                                <option value="Autre" {{ $participant->category == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="project_description" :value="__('Description du Projet')" />
                            <textarea id="project_description" name="project_description" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('project_description', $participant->project_description) }}</textarea>
                            <x-input-error :messages="$errors->get('project_description')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('participants.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Annuler</a>
                        <x-primary-button>
                            {{ __('Mettre à jour') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
