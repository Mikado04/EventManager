@extends('layouts.app')

@section('title', 'Historique Check-in')

@section('content')
<div class="container mx-auto px-4 mt-28">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-primaire-0 text-4xl font-bold">Historique des entrées</h1>
                <p class="text-pen-0 mt-2">{{ $event->title }}</p>
            </div>
            <a href="{{ route('events.check-in', $event) }}" 
                class="inline-flex items-center text-white bg-cta-0 hover:bg-cta-600 box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base px-4 py-2.5 focus:outline-none">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Retour au scanner
            </a>
        </div>
        
        <div class="bg-secondaire-0 p-4 rounded-lg shadow border-2 border-primaire-0 mb-4">
            <p class="text-pen-0 text-xl">
                <strong>Total scanné :</strong> <span class="text-primaire-0 font-bold">{{ $checkedInParticipants->count() }}</span>
            </p>
        </div>
        
        <div class="bg-secondaire-0 rounded-lg shadow border-2 border-primaire-0 overflow-hidden">
            <table class="w-full">
                <thead class="bg-primaire-0 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">Nom</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Type de ticket</th>
                        <th class="px-6 py-3 text-left">Heure d'entrée</th>
                    </tr>
                </thead>
                <tbody class="text-pen-0">
                    @forelse($checkedInParticipants as $participant)
                        <tr class="border-b border-primaire-0/20 hover:bg-primaire-0/5">
                            <td class="px-6 py-4">{{ $participant->name }}</td>
                            <td class="px-6 py-4">{{ $participant->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-sm
                                    @if($participant->ticket->name === 'gratuit') bg-blue-200 text-blue-800
                                    @elseif($participant->ticket->name === 'standard') bg-green-200 text-green-800
                                    @elseif($participant->ticket->name === 'vip') bg-violet-200 text-violet-800
                                    @else bg-primaire-200 text-primaire-800
                                    @endif">
                                    {{ ucfirst($participant->ticket->name) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $participant->checked_in_at->format('d/m/Y à H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-pen-0/50">
                                <i class="fa-solid fa-inbox text-4xl mb-2"></i>
                                <p>Aucune entrée enregistrée pour le moment</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection