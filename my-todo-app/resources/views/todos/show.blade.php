<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Todo Details') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('todos.edit', $todo) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('todos.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    {{-- Status Badge --}}
                    <div class="mb-6">
                        @if($todo->is_completed)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Completed
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Pending
                            </span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 {{ $todo->is_completed ? 'line-through text-gray-500' : '' }}">
                            {{ $todo->title }}
                        </h3>
                    </div>

                    {{-- Description --}}
                    @if($todo->description)
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Description</h4>
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $todo->description }}</p>
                        </div>
                    @endif

                    {{-- Details Grid --}}
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        {{-- Priority --}}
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Priority</h4>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium
                                {{ $todo->priority === 'high' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $todo->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $todo->priority === 'low' ? 'bg-green-100 text-green-800' : '' }}">
                                {{ ucfirst($todo->priority) }}
                            </span>
                        </div>

                        {{-- Due Date --}}
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Due Date</h4>
                            @if($todo->due_date)
                                <span class="text-gray-700 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $todo->due_date->format('F d, Y') }}
                                    @if($todo->due_date->isPast() && !$todo->is_completed)
                                        <span class="ml-2 text-red-500 text-sm">(Overdue)</span>
                                    @elseif($todo->due_date->isToday())
                                        <span class="ml-2 text-orange-500 text-sm">(Due today)</span>
                                    @endif
                                </span>
                            @else
                                <span class="text-gray-400">Not set</span>
                            @endif
                        </div>

                        {{-- Created At --}}
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Created</h4>
                            <span class="text-gray-700">{{ $todo->created_at->format('F d, Y \a\t h:i A') }}</span>
                        </div>

                        {{-- Updated At --}}
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Last Updated</h4>
                            <span class="text-gray-700">{{ $todo->updated_at->format('F d, Y \a\t h:i A') }}</span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center px-4 py-2 {{ $todo->is_completed ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest transition ease-in-out duration-150">
                                @if($todo->is_completed)
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Mark as Pending
                                @else
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Mark as Complete
                                @endif
                            </button>
                        </form>

                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this todo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete Todo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
