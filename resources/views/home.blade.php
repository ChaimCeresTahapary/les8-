<x-layouts.app>
    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-8">
        <div class="flex items-center gap-8 w-full max-w-5xl">
            <div class="flex-1 bg-white rounded-2xl shadow-2xl p-12">

                <!-- Quote Section -->
                <div class="text-center mb-12">
                    <blockquote class="text-4xl md:text-5xl font-serif text-gray-800 leading-tight">
                        <div class="flex justify-start mb-4">
                            <svg class="w-12 h-12 text-indigo-200" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                            </svg>
                        </div>
                        <p>{{ $teacher->quotes()->first()->content }}</p>
                        <div class="flex justify-end mt-4">
                            <svg class="w-12 h-12 text-indigo-200 transform rotate-180" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                            </svg>
                        </div>
                    </blockquote>
                </div>

                <!-- Teacher Section -->
                <div class="flex items-center justify-center gap-4 pt-8 border-t border-gray-200">
                    <img
                        src="{{ $teacher->image }}?fit=crop"
                        alt="Teacher"
                        class="w-16 h-16 rounded-full object-cover ring-4 ring-indigo-100"
                    >
                    <div class="text-left">
                        <p class="text-xl font-semibold text-gray-900">{{ $teacher->name }}</p>
                        <p class="text-sm text-gray-500">{{ $teacher->job_title }}</p>
                    </div>
                </div>
            </div>

            <!-- Next Arrow Button -->
            <a href="{{ route('home') }}" class="bg-white hover:bg-indigo-50 rounded-full p-4 shadow-lg hover:shadow-xl transition-all duration-300 flex-shrink-0 group">
                <svg class="w-8 h-8 text-indigo-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</x-layouts.app>
