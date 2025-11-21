<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Pet</title>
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

<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl border border-[#009688]/20 p-12">

        <h2 class="text-4xl font-semibold text-center mb-10 text-[#009688]">
            Add New Pet Entry
        </h2>

        <form action="{{ route('pets.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-10">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="text-sm font-medium">Name</label>
                    <input type="text" name="name" required 
                           class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688] focus:outline-none">
                </div>

                <div>
                    <label class="text-sm font-medium">Species</label>
                    <select name="species" required
                            class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688] cursor-pointer">
                        <option value="">Choose species</option>
                        <option>Dog</option>
                        <option>Cat</option>
                        <option>Rabbit</option>
                        <option>Hamster</option>
                        <option>Guinea Pig</option>
                        <option>Bird</option>
                        <option>Fish</option>
                        <option>Turtle</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Breed</label>
                    <input type="text" name="breed" required 
                           class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688]">
                </div>

                <div>
                    <label class="text-sm font-medium">Age</label>
                    <input type="number" name="age" required 
                           class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688]">
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="text-sm font-medium">Sex</label>
                    <select name="sex" required
                            class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688] cursor-pointer">
                        <option value="">Choose sex</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Owner Name</label>
                    <input type="text" name="owner_name" required
                           class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688]">
                </div>

                <div>
                    <label class="text-sm font-medium">Owner Contact</label>
                    <input type="text" name="owner_contact" required
                           class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688]">
                </div>

                <div>
                    <label class="text-sm font-medium">Visit Reason</label>
                    <select name="visit_reason" required
                            class="w-full px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688] cursor-pointer">
                        <option value="">Choose reason</option>
                        <option>Vaccination</option>
                        <option>Grooming</option>
                        <option>Deworming</option>
                        <option>General Checkup</option>
                        <option>Dental Cleaning</option>
                        <option>Nail Trimming</option>
                        <option>Ear Cleaning</option>
                        <option>Bathing</option>
                        <option>Parasite Treatment</option>
                        <option>Follow-up Checkup</option>
                    </select>
                </div>
            </div>

            <div class="md:col-span-2 space-y-6">

                <div>
                    <label class="text-sm font-medium">Status</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-2">
                        @foreach (['Waiting', 'Ongoing Treatment', 'For Pickup', 'Completed'] as $status)
                        <label class="flex items-center gap-2 bg-[#B2DFDB] px-4 py-2 rounded-xl cursor-pointer border border-[#009688]/40">
                            <input type="radio" name="status" value="{{ $status }}" required> {{ $status }}
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Date of Visit</label>
                    <input type="date" name="date_of_visit" required
                           class="w-full md:w-1/3 px-4 py-3 rounded-xl bg-[#B2DFDB] border border-[#009688]/40 focus:ring-2 focus:ring-[#009688]">
                </div>
            </div>

            <div class="md:col-span-2 flex justify-center gap-6 mt-10">
                <button type="submit" 
                        class="px-10 py-3 bg-[#009688] hover:bg-[#00796B] text-white font-semibold rounded-xl shadow-md transition">
                    Submit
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
