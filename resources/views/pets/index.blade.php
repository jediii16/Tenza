<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #FAFAFA; 
            color: #37474F;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col items-center py-10 px-6">

    <h1 class="text-5xl font-bold mb-2 text-[#009688] tracking-wide">Tenza</h1>
    <p class="text-lg font-medium mb-8 text-[#37474F]/80">Your trusted veterinary assistant 🐾</p>

    <div class="w-full max-w-[1800px] bg-white shadow-xl rounded-2xl p-10 border border-[#009688]/20">

        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <h2 class="text-3xl font-semibold text-[#37474F]">Pet List</h2>

            <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">

                <form method="GET" action="{{ route('pets.index') }}" 
                      class="flex w-full md:w-auto gap-3">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search pets by name or species..."
                        value="{{ request('search') }}"
                        class="w-full md:w-96 px-4 py-2.5 rounded-xl border border-[#009688] bg-[#B2DFDB] text-[#37474F] placeholder-[#37474F]/50 focus:outline-none focus:ring-2 focus:ring-[#009688]">
                    <button 
                        type="submit" 
                        class="px-5 py-2.5 bg-[#009688] text-white rounded-xl font-medium hover:bg-[#00796B] transition">
                        Search
                    </button>
                </form>

                <a href="{{ route('pets.create') }}" 
                   class="px-5 py-2.5 bg-[#FF7043] text-white font-medium rounded-xl hover:bg-[#F4511E] transition whitespace-nowrap text-center">
                    + Add New Pet
                </a>
            </div>
        </div>

        <table class="w-full text-left text-base border-collapse">
            <thead>
                <tr class="bg-[#009688] text-white">
                    <th class="px-4 py-3 w-[12%]">Name</th>
                    <th class="px-4 py-3 w-[10%]">Species</th>
                    <th class="px-4 py-3 w-[10%]">Breed</th>
                    <th class="px-4 py-3 w-[6%]">Age</th>
                    <th class="px-4 py-3 w-[6%]">Sex</th>
                    <th class="px-4 py-3 w-[15%]">Owner Name</th>
                    <th class="px-4 py-3 w-[12%]">Contact</th>
                    <th class="px-4 py-3 w-[14%]">Visit Reason</th>
                    <th class="px-4 py-3 w-[8%]">Status</th>
                    <th class="px-4 py-3 w-[14%]">Date of Visit</th>
                    <th class="px-4 py-3 w-[10%] text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pets as $pet)
                <tr class="hover:bg-[#B2DFDB]/30 transition border-b border-gray-200">
                    <td class="px-4 py-3">{{ $pet->name }}</td>
                    <td class="px-4 py-3">{{ $pet->species }}</td>
                    <td class="px-4 py-3">{{ $pet->breed }}</td>
                    <td class="px-4 py-3">{{ $pet->age }}</td>
                    <td class="px-4 py-3">{{ $pet->sex }}</td>
                    <td class="px-4 py-3">{{ $pet->owner_name }}</td>
                    <td class="px-4 py-3">{{ $pet->owner_contact }}</td>
                    <td class="px-4 py-3">{{ $pet->visit_reason }}</td>
                    <td class="px-4 py-3">{{ $pet->status }}</td>
                    <td class="px-4 py-3">{{ $pet->date_of_visit }}</td>

                    <td class="px-4 py-3 flex flex-col md:flex-row gap-2 justify-center">
                        <a href="{{ route('pets.edit', $pet->id) }}" 
                            class="bg-[#FF7043] text-white px-3 py-1.5 rounded-md hover:bg-[#F4511E] transition text-center">
                            📝
                        </a>

                        <form action="{{ route('pets.destroy', $pet->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Delete this pet?')"
                                class="bg-red-600 text-white px-3 py-1.5 rounded-md hover:bg-red-500 transition text-center">
                                🗑️
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="11" class="text-center px-4 py-8 text-gray-500">
                        No pets recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</body>
</html>
