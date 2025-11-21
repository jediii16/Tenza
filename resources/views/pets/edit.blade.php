<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Pet Information</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-[#FAFAFA] min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-4xl bg-white shadow-xl rounded-3xl border border-[#B2DFDB] p-12">

        <h2 class="text-3xl font-semibold text-center mb-10 text-[#009688]">
            Update Pet Information
        </h2>

        <form action="{{ route('pets.update', $pet->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @csrf
            @method('PUT')

            <div class="space-y-5">

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Name</label>
                    <input type="text" name="name" value="{{ $pet->name }}" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Species</label>
                    <select name="species" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] cursor-pointer outline-none">
                        <option value="">Choose species</option>
                        @foreach(['Dog','Cat','Rabbit','Hamster','Guinea Pig','Bird','Fish','Turtle'] as $species)
                            <option value="{{ $species }}" {{ $pet->species == $species ? 'selected' : '' }}>
                                {{ $species }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Breed</label>
                    <input type="text" name="breed" value="{{ $pet->breed }}" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Age</label>
                    <input type="number" name="age" value="{{ $pet->age }}" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] outline-none">
                </div>

            </div>

            <div class="space-y-5">

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Sex</label>
                    <select name="sex" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] cursor-pointer outline-none">
                        <option value="">Choose sex</option>
                        <option {{ $pet->sex == 'Male' ? 'selected' : '' }}>Male</option>
                        <option {{ $pet->sex == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Owner Name</label>
                    <input type="text" name="owner_name" value="{{ $pet->owner_name }}" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Owner Contact</label>
                    <input type="text" name="owner_contact" value="{{ $pet->owner_contact }}" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Visit Reason</label>
                    <select name="visit_reason" required
                        class="w-full px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] cursor-pointer outline-none">
                        <option value="">Choose reason</option>
                        @foreach([
                            'Vaccination','Grooming','Deworming','General Checkup','Dental Cleaning',
                            'Nail Trimming','Ear Cleaning','Bathing','Parasite Treatment','Follow-up Checkup'
                        ] as $reason)
                            <option value="{{ $reason }}" {{ $pet->visit_reason == $reason ? 'selected' : '' }}>
                                {{ $reason }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="md:col-span-2 space-y-5">

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Status</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-2 text-[#37474F]">
                        @foreach(['Waiting','Ongoing Treatment','For Pickup','Completed'] as $status)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="status" value="{{ $status }}"
                                    {{ $pet->status == $status ? 'checked' : '' }}
                                    class="text-[#009688] focus:ring-[#009688]">
                                {{ $status }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium text-[#37474F]">Date of Visit</label>
                    <input type="date" name="date_of_visit" value="{{ $pet->date_of_visit }}" required
                        class="w-full md:w-1/3 px-4 py-3 rounded-xl bg-[#E0F2F1] border border-[#B2DFDB] focus:border-[#009688] outline-none">
                </div>

            </div>

            <div class="md:col-span-2 flex justify-center gap-6 mt-8">

                <button type="submit"
                    class="px-10 py-3 bg-[#009688] hover:bg-[#00796B] text-white font-semibold rounded-xl shadow-md transition">
                    Save Changes
                </button>

                <a href="{{ route('pets.index') }}"
                    class="px-10 py-3 bg-[#FF7043] hover:bg-[#F4511E] text-white font-semibold rounded-xl shadow-md transition">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</body>
</html>
