@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow border border-gray-200">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Student</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-gray-700 mb-1">Full Name</label>
                <input name="name" value="{{ $student->name }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Father Name</label>
                <input name="father_name" value="{{ $student->father_name }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Phone</label>
                <input name="phone" value="{{ $student->phone }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Email</label>
                <input name="email" value="{{ $student->email }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Address</label>
                <input name="address" value="{{ $student->address }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Gender</label>
                <select name="gender" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                    <option value="">Select Gender</option>
                    <option value="male" {{ $student->gender=='male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ $student->gender=='female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Date of Birth</label>
                <input type="date" name="dob" value="{{ $student->dob }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Tazkira Number</label>
                <input name="tazkira" value="{{ $student->tazkira }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1">Status</label>
                <select name="status" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                    <option value="active" {{ $student->status=='active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $student->status=='inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Student
            </button>
        </div>
    </form>
</div>

@endsection
