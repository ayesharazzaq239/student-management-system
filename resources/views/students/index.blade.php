<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Registered Students') }}
            </h2>

            <!-- Add New Student Button -->
            <a href="{{ route('students.create') }}" 
               class="px-4 py-2 text-white font-bold rounded-lg text-sm shadow inline-block" 
               style="background-color: #4f46e5; text-decoration: none;">
                + Add New Student
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                
                @if (session('success'))
                <div class="mb-4 p-4 text-sm text-green-800 bg-green-100 rounded-lg border border-green-200" role="alert">
                    {{ session('success') }}
                </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                            <tr>
                                <th scope="col" class="px-6 py-3">Student ID</th>
                                <th scope="col" class="px-6 py-3">Name</th>
                                <th scope="col" class="px-6 py-3">Email</th>
                                <th scope="col" class="px-6 py-3">Department</th>
                                <th scope="col" class="px-6 py-3">Semester</th>
                                <th scope="col" class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                            <tr class="bg-white border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $student->student_id ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $student->name }}
                                </td>
                                <td class="px-6 py-4">{{ $student->email }}</td>
                                <td class="px-6 py-4">{{ $student->department ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $student->semester ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="{{ route('students.edit', $student->id) }}" 
                                       class="font-semibold hover:underline mr-2" 
                                       style="color: #4f46e5;">
                                        Edit
                                    </a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="font-semibold text-red-600 hover:underline ml-2" 
                                                onclick="return confirm('Are you sure you want to delete this student?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $students->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>